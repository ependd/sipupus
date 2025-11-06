<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Student;
use App\Models\Book;
use App\Models\Setting;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $query = Loan::with(['student', 'book'])
                     ->orderByRaw("FIELD(status, 'Dipinjam', 'Terlambat', 'Dikembalikan')")
                     ->orderBy('due_date', 'asc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $loans = $query->paginate(25)->appends($request->query());
        $settings = Setting::all()->keyBy('key');
        $finePerDay = (int) $settings->get('fine_per_day', (object)['value' => 3000])->value;

        return view('loans.index', compact('loans', 'finePerDay'));
    }

    public function create()
    {
        $books = Book::where('stock', '>', 0)->orderBy('title')->get();
        $students = Student::where('status', 'Aktif')->orderBy('nama')->get();
        return view('loans.create', compact('books', 'students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_nis' => 'required|exists:students,nis',
            'book_id' => 'required|exists:books,id',
        ]);

        $student = Student::where('nis', $validated['student_nis'])->firstOrFail();
        $book = Book::findOrFail($validated['book_id']);

        if ($book->stock <= 0) {
            return back()->with('error', 'Stok buku "' . $book->title . '" habis!');
        }

        $settings = Setting::all()->keyBy('key');
        $loanDuration = (int) $settings->get('loan_duration', (object)['value' => 7])->value;

        $borrowDate = Carbon::today();
        $dueDate = $borrowDate->copy()->addDays($loanDuration);

        $book->decrement('stock');
        if ($book->stock == 0 && $book->status == 'Tersedia') {
            $book->status = 'Dipinjam';
            $book->save();
        }

        Loan::create([
            'student_nis' => $student->nis,
            'book_id' => $book->id,
            'date_borrowed' => $borrowDate,
            'due_date' => $dueDate,
            'status' => 'Dipinjam',
        ]);

        return redirect()->route('loans.index')->with('success', 'Buku "' . $book->title . '" berhasil dipinjam oleh ' . $student->nama . '.');
    }

    public function returnBook(Loan $loan)
    {
        if ($loan->status !== 'Dipinjam') {
            return back()->with('error', 'Buku ini sudah dikembalikan sebelumnya.');
        }

        $settings = Setting::all()->keyBy('key');
        $finePerDay = (int) $settings->get('fine_per_day', (object)['value' => 3000])->value;

        $today = Carbon::today();
        $dueDate = Carbon::parse($loan->due_date);

        $fine = 0;
        $status = 'Dikembalikan';

        if ($today->isAfter($dueDate)) {
            $daysLate = $dueDate->diffInDays($today);
            $fine = $daysLate * $finePerDay;
            $status = 'Terlambat';
        }

        $loan->update([
            'date_returned' => $today,
            'status' => $status,
            'fine_incurred' => $fine,
        ]);

        $book = $loan->book;
        $book->increment('stock');
        if ($book->status == 'Dipinjam') {
            $book->status = 'Tersedia';
            $book->save();
        }

        $msg = 'Buku berhasil dikembalikan.';
        if ($fine > 0) $msg .= ' Denda: Rp ' . number_format($fine);
        return back()->with('success', $msg);
    }
}
