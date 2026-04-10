<div style="font-family: sans-serif; color: #333;">
    <h1 style="color: #f97316;">ISI BURGER 🍔</h1>
    <p>Bonjour <strong>{{ $commande->user->name }}</strong>,</p>
    <p>Bonne nouvelle ! Votre commande a bien été enregistrée et elle est en cours de préparation.</p>
    
    <div style="background: #f3f4f6; padding: 15px; border-radius: 8px;">
        <p><strong>Détails de la commande :</strong></p>
        <ul>
            <li>Burger : {{ $commande->burger->nom }}</li>
            <li>Quantité : {{ $commande->quantite }}</li>
            <li>Total : {{ number_format($commande->prix_total, 0, ',', ' ') }} FCFA</li>
        </ul>
    </div>

    <p>Nous vous enverrons un autre email dès qu'elle sera prête !</p>
    <p>À bientôt chez ISI BURGER.</p>
</div>