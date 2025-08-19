// POST /api/loans
<?php

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LoanController
{
    protected $catalogue;

    public function __construct($catalogue)
    {
        $this->catalogue = $catalogue;
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'book_id'      => ['required','integer','min:1'],
            'borrower_name'=> ['required','string','max:255'],
            'loan_days'    => ['required','integer','min:1'],
        ]);

        // vérifie que le livre existe + stock dispo via le client Catalogue
        $book = $this->catalogue->getBook($data['book_id']);
        if (!$book) {
            return response()->json(['message' => 'Book not found.'], 404);
        }
        if (($book['stock_available'] ?? 0) < 1) {
            return response()->json(['message' => 'No stock available.'], 422);
        }

        // décrémente (delta -1)
        $ok = $this->catalogue->adjustStock($data['book_id'], -1);
        if (!$ok) {
            return response()->json(['message' => 'Cannot decrement stock.'], 422);
        }

        $loan = new Loan();
        $loan->book_id = $data['book_id'];
        $loan->borrower_name = $data['borrower_name'];
        $loan->loan_date = now();
        $loan->due_date = now()->addDays($data['loan_days']);
        $loan->status = 'ONGOING';
        $loan->save();

        return response()->json(['data' => $loan], 201);
    }

    // POST/PUT /api/loans/{loan}/return
    public function return(Request $request, Loan $loan): JsonResponse
    {
        // idempotent: si déjà retourné, renvoyer l'objet tel quel
        if ($loan->status === 'RETURNED') {
            return response()->json(['data' => $loan]);
        }

        // ré-incrémente le stock (delta +1)
        $ok = $this->catalogue->adjustStock($loan->book_id, +1);
        if (!$ok) {
            return response()->json(['message' => 'Cannot increment stock.'], 422);
        }

        $loan->return_date = now();
        $loan->status = 'RETURNED';
        $loan->save();

        return response()->json(['data' => $loan]);
    }
}