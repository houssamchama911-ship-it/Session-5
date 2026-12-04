<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma bibliothèque</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    

<div class="container">
    <header>
        <div class="livre">
        <img  src="livre.png">
        </div>
        
         <div class="stats">
            <h1>Ma bibliothèque</h1>
            <span class="stat-badge">
                Livres disponibles : <?= $livresDisponibles ?> / <?= $totalCatalogue ?>
            </span>
            
            <?php foreach ($livresAffiches as $books): ?>
                <span class="stat-badge">
                    <?= htmlspecialchars($categorie) ?> : <?= $nombre ?>
                </span>
            <?php endforeach; ?>
        </div>
    </header>

    <main>
        <h2>Liste des livres publiés après 2010</h2>

        <div class="grid">
            <?php foreach ($tousLesLivres as $book): ?>
                <div class="card">
                    <div class="livre-2">
                      <img  src="livre.png">
                     </div>

                    <div>
                        <h3><?= htmlspecialchars($book['titre']) ?></h3>
                        <p><strong>Auteur :</strong> <?= htmlspecialchars($book['auteur']) ?></p>
                        <p><strong>Catégorie :</strong> <?= htmlspecialchars($book['categorie']) ?></p>
                        <p><strong>Année :</strong> <?= htmlspecialchars($book['annee_publication']) ?></p>
                    </div>

                    <div class="status">
                        <?php if ($book['disponible']): ?>
                            <span class="disponible">&bull; Disponible</span>
                        <?php else: ?>
                            <span class="emprunte">&bull; Emprunté</span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
</div>

</body>
</html>