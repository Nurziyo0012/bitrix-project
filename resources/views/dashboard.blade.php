@extends('layouts.app')

@section('content')
<style>
    .dashboard-wrapper {
        max-width: 800px;
        margin: 40px auto;
        font-family: Arial, sans-serif;
        padding: 0 15px;
    }

    .balance-box {
        background-color: #f0f8ff;
        border: 1px solid #cce;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 30px;
    }

    .balance-box h3 {
        margin-bottom: 10px;
        color: #333;
    }

    .form-box {
        background-color: #fff;
        border: 1px solid #ddd;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 30px;
    }

    .form-box h4 {
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 15px;
        color: #555;
    }

    .form-box input[type="number"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    .form-box .btn-group {
        display: flex;
        gap: 10px;
    }

    .form-box button {
        flex: 1;
        padding: 10px;
        border: none;
        border-radius: 4px;
        color: white;
        font-weight: bold;
        cursor: pointer;
    }

    .btn-add {
        background-color: #28a745;
    }

    .btn-subtract {
        background-color: #dc3545;
    }

    .transactions-box {
        border: 1px solid #ddd;
        border-radius: 8px;
        overflow-x: auto;
    }

    .transactions-box h4 {
        padding: 15px;
        background-color: #f7f7f7;
        border-bottom: 1px solid #eee;
        font-size: 18px;
        font-weight: bold;
        color: #555;
        margin: 0;
    }

    .transactions-box table {
        width: 100%;
        border-collapse: collapse;
        min-width: 400px;
    }

    .transactions-box th, .transactions-box td {
        padding: 12px;
        border-bottom: 1px solid #eee;
        text-align: left;
    }

    .transactions-box th {
        background-color: #f7f7f7;
    }

    .pagination {
        margin-top: 20px;
        display: flex;
        justify-content: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .pagination a {
        padding: 8px 12px;
        background-color: #007bff;
        color: white;
        border-radius: 4px;
        text-decoration: none;
    }

    .pagination a:hover {
        background-color: #0056b3;
    }

    /* 📱 Responsive tweaks */
    @media (max-width: 600px) {
        .form-box .btn-group {
            flex-direction: column;
        }

        .form-box button {
            width: 100%;
        }

        .balance-box, .form-box, .transactions-box {
            padding: 15px;
        }

        .transactions-box table {
            font-size: 14px;
        }
    }
</style>

<div class="dashboard-wrapper">
    <!-- Balans -->
    <div class="balance-box">
        <h3>Balans: {{ $user->balance }} ball</h3>
        <p>Foydalanuvchi ID: {{ $user->id }}</p>
    </div>

    <!-- Ball qo‘shish/ayirish formasi -->
    <div class="form-box">
        <h4>Add or Subtraction</h4>
        <form action="{{ route('update.points') }}" method="POST">
            @csrf
            <input type="number" name="amount" placeholder="Ball miqdorini kiriting" required>
            <div class="btn-group">
                <button type="submit" name="type" value="add" class="btn-add">Qo‘shish</button>
                <button type="submit" name="type" value="subtract" class="btn-subtract">Ayirish</button>
            </div>
        </form>
    </div>

    <!-- Tranzaksiyalar -->
    <div class="transactions-box">
        <h4>Transactions</h4>
        <table>
            <thead>
                <tr>
                    <th>Sana</th>
                    <th>Ball</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->created_at->format('Y-m-d H:i') }}</td>
                        <td>{{ $transaction->amount }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Sahifalash -->
    <div class="pagination">
        {{ $transactions->links() }}
    </div>
</div>
@endsection