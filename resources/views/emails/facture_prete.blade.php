<div style="font-family: sans-serif;">
    <h1 style="color: #f97316;">Votre commande est prête ! 🚀</h1>
    <p>Bonjour {{ $commande->user->name }},</p>
    <p>Votre burger est chaud et n'attend plus que vous.</p>
    <p>Vous trouverez votre facture en consultant votre espace client ou en cliquant sur le lien ci-dessous.</p>
    
    <p><strong>Montant à régler : {{ number_format($commande->prix_total, 0, ',', ' ') }} FCFA</strong></p>
    
    <p>Merci de votre confiance !</p>
</div>