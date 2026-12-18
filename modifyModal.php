<?php 
    require __DIR__ . '/database.php';
    require __DIR__ . '/SqlQuery.php';
    $id = $_GET['id'];
    $categorie = $pdo->query($sqlCategorie)->fetchAll();
    // $article   = $pdo->query($sql)->fetchAll();
    $stmt = $pdo->prepare($objecttoModify);
    $stmt->execute(['id' => $id]);
    $article = $stmt->fetch(PDO::FETCH_ASSOC);

?>



<?php require __DIR__ . '/header.php'; ?>

4<div id="modifymodal" class="fixed inset-0 z-50 items-center justify-center bg-teal-950/60 p-4 left-45">
  <a href="index.php" aria-label="Fermer" class="absolute inset-0 cursor-default"></a>

  <div class="relative w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
    <div class="flex items-start justify-between bg-teal-950 px-6 py-4 text-white">
      <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-amber-300">Modifier l'article</p>
        <h2 class="text-lg font-bold"><?= htmlspecialchars($article['nom']) ?></h2>
      </div>
      <a href="index.php" aria-label="Fermer" class="px-2 text-2xl leading-none text-teal-200 hover:text-white">&times;</a>
    </div>

    <form action="#" method="post" class="max-h-[75vh] space-y-4 overflow-y-auto p-6">
      <input type="hidden" name="id" value="<?= (int)$article['id'] ?>">

      <div class="grid gap-4 sm:grid-cols-2">
        <label class="block text-sm font-medium text-slate-700">Référence
          <input name="reference" value="<?= htmlspecialchars($article['reference']) ?>" readonly
                 class="mt-1 w-full cursor-not-allowed rounded-lg border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-500">
        </label>
        <label class="block text-sm font-medium text-slate-700">Date de création
          <input type="text" name="date" value="<?= htmlspecialchars($article['date_Creation'])?>" readonly
                 class="mt-1 w-full cursor-not-allowed rounded-lg border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-500">
        </label>
      </div>

      <label class="block text-sm font-medium text-slate-700">Nom
        <input name="nom" value="<?= htmlspecialchars($article['nom']) ?>" required
               class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-700/30">
      </label>

      <label class="block text-sm font-medium text-slate-700">Description
        <input name="description" value="<?= htmlspecialchars($article['Art_descriptions']) ?>"
               class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-700/30">
      </label>

      <div class="grid gap-4 sm:grid-cols-2">
        <label class="block text-sm font-medium text-slate-700">Prix unitaire (DH)
          <input type="number" name="prix" min="0" step="0.01" value="<?= htmlspecialchars($article['prix']) ?>" required
                 class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-700/30">
        </label>
        <label class="block text-sm font-medium text-slate-700">Quantité en stock
          <input type="number" name="quantite" min="0" value="<?= (int)$article['quantite'] ?>" required
                 class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-700/30">
        </label>
      </div>

      <label class="block text-sm font-medium text-slate-700">Catégorie
        <select name="cat" required
                class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-700/30">
          <?php foreach ($categorie as $c): ?>
            <option value="<?= $c['id'] ?>" <?= ($article['categorie_id'] ?? 0) == $c['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($c['nom']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>

      <div class="flex justify-end gap-2 border-t border-slate-200 pt-4">
        <a href="index.php" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-100">Annuler</a>
        <a href="index.php">
        <button class="cursor-pointer rounded-lg bg-teal-800 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-900">Enregistrer</button>
        </a>
    </div>
    </form>
  </div>
</div>