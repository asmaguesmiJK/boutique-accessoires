@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Votre Panier</h1>

    @if(count($cartItems) > 0)
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Produit</th>
                <th>Prix</th>
                <th>Quantité</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cartItems as $id => $item)
            <tr>
                <td>{{ $item['name'] }}</td>
                <td>{{ number_format($item['price'], 2, ',', ' ') }} €</td>
                <td>{{ $item['quantity'] }}</td>
                <td>{{ number_format($item['price'] * $item['quantity'], 2, ',', ' ') }} €</td>
                <td>
                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-end"><strong>Total :</strong></td>
                <td colspan="2"><strong>{{ number_format($total, 2, ',', ' ') }} €</strong></td>
            </tr>
        </tfoot>
    </table>
    @else
    <div class="alert alert-info">
        Votre panier est vide.
    </div>
    @endif
</div>
@endsection