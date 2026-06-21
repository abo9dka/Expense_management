<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;

class ExpenseController extends Controller
{
    public function index()
    {

        $expenses = Expense::all();

        $totalUSD = Expense::where('currency', 'USD')->sum('amount');

        $totalSYP = Expense::where('currency', 'SYP')->sum('amount');

        $types = Expense::select('type')
            ->distinct()
            ->get();

        return view('index', compact(
            'expenses',
            'totalUSD',
            'totalSYP',
            'types'
        ));
    }
    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        $data = $request->all();

        $data['amount'] = str_replace(',', '', $data['amount']);

        Expense::create($data);

        return redirect('/');
    }
    public function destroy($id)
    {
        $expense = Expense::findOrFail($id);
        $expense->delete();

        return redirect('/');
    }
    public function edit($id)
    {
        $expense = Expense::findOrFail($id);
        return view('edit', compact('expense'));
    }

    public function update(Request $request, $id)
    {
        $expense = Expense::findOrFail($id);

        $data = $request->all();

        $data['amount'] = str_replace(',', '', $data['amount']);

        $expense->update($data);

        return redirect('/');
    }

    public function filter($type)
    {

        $expenses = Expense::where('type', $type)->get();

        $totalUSD = $expenses
            ->where('currency', 'USD')
            ->sum('amount');

        $totalSYP = $expenses
            ->where('currency', 'SYP')
            ->sum('amount');

        return view('filter', compact(

            'expenses',

            'type',

            'totalUSD',

            'totalSYP'

        ));
    }
}
