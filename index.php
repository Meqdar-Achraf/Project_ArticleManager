<?php
    require __DIR__ . '/database.php';
    $sql = 'SELECT articles.*, categories.nom AS categorie FROM articles
    JOIN categories ON articles.id_categorie = categories.id
    ORDER BY articles.id ASC';
    $sqlCategorie = 'SELECT categories.*, count(articles.id) AS Total_article FROM  categories 
    JOIN articles ON  categories.id = articles.id_categorie
    GROUP BY categories.id';
    $articles   = $pdo->query($sql)->fetchAll();
    $categories = $pdo->query($sqlCategorie)->fetchAll();
?>


<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>ArticleManager – Catalogue</title>
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>

<body class="bg-slate-100 text-slate-900">
    <header class="bg-teal-950 text-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center gap-3 p-4">
            <h1 class="mr-auto text-2xl font-extrabold">ArticleManager</h1><a
                class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer bg-teal-800"
                href="#articles">Articles</a><a
                class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer bg-teal-800"
                href="#categories">Catégories</a>
        </div>
    </header>
    <main class="mx-auto max-w-6xl space-y-10 p-4">
        <section id="articles" class="space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold">Articles</h2><button type="button" popovertarget="na"
                    class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer bg-amber-400">Ajouter un
                    article</button>
            </div>

            <div class="overflow-x-auto rounded-lg border bg-white">
                <table class="w-full text-left text-sm">
                    <tr class="bg-slate-50">
                        <th class="px-3 py-2">ID</th>
                        <th class="px-3 py-2">Référence</th>
                        <th class="px-3 py-2">Nom</th>
                        <th class="px-3 py-2">Catégorie</th>
                        <th class="px-3 py-2">Prix</th>
                        <th class="px-3 py-2">Stock</th>
                        <th class="px-3 py-2">Actions</th>
                    </tr>
                    <?php foreach ($articles as $article): ?>
                    <tr class="border-t">
                        <td class="px-3 py-2"><?= $article['id'] ?></td>
                        <td class="px-3 py-2"><?= $article['reference'] ?></td>
                        <td class="px-3 py-2"><?= $article['nom'] ?></td>
                        <td class="px-3 py-2"><?= $article['categorie'] ?></td>
                        <td class="px-3 py-2"><?= $article['prix'] ?></td>
                        <td class="px-3 py-2"><?= $article['quantite'] ?></td>
                        <td class="whitespace-nowrap px-3 py-2">
                            <button type="button" popovertarget="va<?= $article['id'] ?>"
                                class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer ">Voir</button>
                            <button type="button" popovertarget="ma<?= $article['id'] ?>"
                                class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer text-teal-700">Modifier</button>
                            <button type="button" popovertarget="sa<?= $article['id'] ?>"
                                class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer text-red-700">Supprimer</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </section>
        
        <!-- categories table -->
        <section id="categories" class="space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold">Catégories</h2><button type="button" popovertarget="nc"
                    class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer bg-amber-400">Ajouter une
                    catégorie</button>
            </div>
            <div class="overflow-x-auto rounded-lg border bg-white">
                <table class="w-full text-left text-sm">
                    <tr class="bg-slate-50">
                        <th class="px-3 py-2">ID</th>
                        <th class="px-3 py-2">Nom</th>
                        <th class="px-3 py-2">Description</th>
                        <th class="px-3 py-2">Articles</th>
                        <th class="px-3 py-2">Actions</th>
                    </tr>
                    <?php foreach ($categories as $categorie): ?>
                    <tr class="border-t">
                        <td class="px-3 py-2"><?= $categorie['id'] ?></td>
                        <td class="px-3 py-2"><?= $categorie['nom'] ?></td>
                        <td class="px-3 py-2"><?= $categorie['cat_description'] ?></td>
                        <td class="px-3 py-2"><?= $categorie['Total_article'] ?></td>
                        <td class="whitespace-nowrap px-3 py-2"><button type="button" popovertarget="vc1"
                                class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer ">Voir</button><button
                                type="button" popovertarget="mc1"
                                class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer text-teal-700">Modifier</button><span
                                class="text-xs text-slate-500">Contient des articles</span></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </section>
    </main>

    <!-- modals -->
    <?php foreach ($articles as $article): ?>
    <div id="va<?= $article['id'] ?>" popover class="m-auto w-[min(92vw,28rem)] rounded-xl border p-5 shadow-xl backdrop:bg-black/50">
        <h2 class="mb-3 text-lg font-bold"><<?= $article['nom'] ?></h2>
        <dl class="grid grid-cols-2 gap-1 text-sm">
            <dt class="text-slate-500">Identifiant</dt>
            <dd><?= $article['id'] ?></dd>
            <dt class="text-slate-500">Référence</dt>
            <dd><?= $article['reference'] ?></dd>
            <dt class="text-slate-500">Nom</dt>
            <dd><?= $article['nom'] ?></dd>
            <dt class="text-slate-500">Description</dt>
            <dd><?= $article['Art_descriptions'] ?></dd>
            <dt class="text-slate-500">Prix</dt>
            <dd><?= $article['prix'] ?></dd>
            <dt class="text-slate-500">Stock</dt>
            <dd><?= $article['quantite'] ?></dd>
            <dt class="text-slate-500">Créé le</dt>
            <dd><?= $article['date_Creation'] ?></dd>
            <dt class="text-slate-500">Catégorie</dt>
            <dd><?= $article['categorie'] ?></dd>
        </dl><button type="button" popovertarget="va<?= $article['id'] ?>" popovertargetaction="hide"
            class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer mt-2 border">Fermer</button>
    </div>
    <?php endforeach; ?>
    <?php foreach ($articles as $article): ?>
    <div id="ma<?= $article['id'] ?>" popover class="m-auto w-[min(92vw,28rem)] rounded-xl border p-5 shadow-xl backdrop:bg-black/50">
        <h2 class="mb-3 text-lg font-bold">Modifier : <?= $article['nom'] ?></h2>
        <form action="#" class="space-y-2">
            <label class="block text-sm">Référence<input
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm" value="<?= $article['reference'] ?>" required disabled></label>
            <label class="block text-sm">Nom<input
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm" value="<?= $article['nom'] ?>" required></label>
            <label class="block text-sm">Description<input
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm"
                    value="<?= $article['Art_descriptions'] ?>"></label>
            <label class="block text-sm">Prix
                unitaire (DH)<input class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm" value="<?= $article['prix'] ?>"
                    type="number" min="0" step="0.01" required>
            </label>
            <label class="block text-sm">Quantité en
                stock<input class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm" value="<?= $article['quantite'] ?>" type="number"
                    min="0" required></label>
            <label class="block text-sm">Date de création<input
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm" value="<?= $article['date_Creation'] ?>" type="" disabled
                    required></label><label class="block text-sm">Catégorie<select
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm" required>
                    <?php foreach ($categories as $categorie): ?>
                    <option ><?php echo $categorie['nom'] ?></option>
                    <?php endforeach; ?>
                </select></label>
                <button class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer bg-teal-800 text-white">Enregistrer</button>
        </form>
        <button type="button" popovertarget="ma<?php echo $article['id'] ?>" popovertargetaction="hide"
            class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer mt-2 border">Fermer</button>
        </div>
    <?php endforeach; ?>
    <?php foreach ($articles as $article): ?>
    <div id="sa<?= $article['id'] ?>" popover class="m-auto w-[min(92vw,28rem)] rounded-xl border p-5 shadow-xl backdrop:bg-black/50">
        <h2 class="mb-3 text-lg font-bold">Supprimer « <?= $article['nom'] ?> » ?</h2>
        <form action="#"><button
                class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer bg-red-700 text-white">Supprimer</button>
        </form>
        <button type="button" popovertarget="sa<?= $article['id'] ?>" popovertargetaction="hide"
            class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer mt-2 border">Fermer</button>
    </div>
    <?php endforeach; ?>

    <!-- categorie -->
    <div id="vc1" popover class="m-auto w-[min(92vw,28rem)] rounded-xl border p-5 shadow-xl backdrop:bg-black/50">
        <h2 class="mb-3 text-lg font-bold">Informatique</h2>
        <dl class="grid grid-cols-2 gap-1 text-sm">
            <dt class="text-slate-500">Identifiant</dt>
            <dd>1</dd>
            <dt class="text-slate-500">Nom</dt>
            <dd>Informatique</dd>
            <dt class="text-slate-500">Description</dt>
            <dd>Ordinateurs et périphériques</dd>
        </dl><button type="button" popovertarget="vc1" popovertargetaction="hide"
            class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer mt-2 border">Fermer</button>
    </div>
    <div id="mc1" popover class="m-auto w-[min(92vw,28rem)] rounded-xl border p-5 shadow-xl backdrop:bg-black/50">
        <h2 class="mb-3 text-lg font-bold">Modifier : Informatique</h2>
        <form action="#" class="space-y-2"><label class="block text-sm">Nom<input
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm" value="Informatique"
                    required></label><label class="block text-sm">Description<input
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm"
                    value="Ordinateurs et périphériques"></label><button
                class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer bg-teal-800 text-white">Enregistrer</button>
        </form><button type="button" popovertarget="mc1" popovertargetaction="hide"
            class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer mt-2 border">Fermer</button>
    </div>
    <div id="vc2" popover class="m-auto w-[min(92vw,28rem)] rounded-xl border p-5 shadow-xl backdrop:bg-black/50">
        <h2 class="mb-3 text-lg font-bold">Téléphonie</h2>
        <dl class="grid grid-cols-2 gap-1 text-sm">
            <dt class="text-slate-500">Identifiant</dt>
            <dd>2</dd>
            <dt class="text-slate-500">Nom</dt>
            <dd>Téléphonie</dd>
            <dt class="text-slate-500">Description</dt>
            <dd>Smartphones et accessoires</dd>
        </dl><button type="button" popovertarget="vc2" popovertargetaction="hide"
            class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer mt-2 border">Fermer</button>
    </div>
    <div id="mc2" popover class="m-auto w-[min(92vw,28rem)] rounded-xl border p-5 shadow-xl backdrop:bg-black/50">
        <h2 class="mb-3 text-lg font-bold">Modifier : Téléphonie</h2>
        <form action="#" class="space-y-2"><label class="block text-sm">Nom<input
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm" value="Téléphonie"
                    required></label><label class="block text-sm">Description<input
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm"
                    value="Smartphones et accessoires"></label><button
                class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer bg-teal-800 text-white">Enregistrer</button>
        </form><button type="button" popovertarget="mc2" popovertargetaction="hide"
            class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer mt-2 border">Fermer</button>
    </div>
    <div id="vc3" popover class="m-auto w-[min(92vw,28rem)] rounded-xl border p-5 shadow-xl backdrop:bg-black/50">
        <h2 class="mb-3 text-lg font-bold">Bureautique</h2>
        <dl class="grid grid-cols-2 gap-1 text-sm">
            <dt class="text-slate-500">Identifiant</dt>
            <dd>3</dd>
            <dt class="text-slate-500">Nom</dt>
            <dd>Bureautique</dd>
            <dt class="text-slate-500">Description</dt>
            <dd>Fournitures de bureau</dd>
        </dl><button type="button" popovertarget="vc3" popovertargetaction="hide"
            class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer mt-2 border">Fermer</button>
    </div>
    <div id="mc3" popover class="m-auto w-[min(92vw,28rem)] rounded-xl border p-5 shadow-xl backdrop:bg-black/50">
        <h2 class="mb-3 text-lg font-bold">Modifier : Bureautique</h2>
        <form action="#" class="space-y-2"><label class="block text-sm">Nom<input
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm" value="Bureautique"
                    required></label><label class="block text-sm">Description<input
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm"
                    value="Fournitures de bureau"></label><button
                class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer bg-teal-800 text-white">Enregistrer</button>
        </form><button type="button" popovertarget="mc3" popovertargetaction="hide"
            class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer mt-2 border">Fermer</button>
    </div>
    <div id="vc4" popover class="m-auto w-[min(92vw,28rem)] rounded-xl border p-5 shadow-xl backdrop:bg-black/50">
        <h2 class="mb-3 text-lg font-bold">Électroménager</h2>
        <dl class="grid grid-cols-2 gap-1 text-sm">
            <dt class="text-slate-500">Identifiant</dt>
            <dd>4</dd>
            <dt class="text-slate-500">Nom</dt>
            <dd>Électroménager</dd>
            <dt class="text-slate-500">Description</dt>
            <dd>Petits appareils de maison</dd>
        </dl><button type="button" popovertarget="vc4" popovertargetaction="hide"
            class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer mt-2 border">Fermer</button>
    </div>
    <div id="mc4" popover class="m-auto w-[min(92vw,28rem)] rounded-xl border p-5 shadow-xl backdrop:bg-black/50">
        <h2 class="mb-3 text-lg font-bold">Modifier : Électroménager</h2>
        <form action="#" class="space-y-2"><label class="block text-sm">Nom<input
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm" value="Électroménager"
                    required></label><label class="block text-sm">Description<input
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm"
                    value="Petits appareils de maison"></label><button
                class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer bg-teal-800 text-white">Enregistrer</button>
        </form><button type="button" popovertarget="mc4" popovertargetaction="hide"
            class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer mt-2 border">Fermer</button>
    </div>
    <div id="vc5" popover class="m-auto w-[min(92vw,28rem)] rounded-xl border p-5 shadow-xl backdrop:bg-black/50">
        <h2 class="mb-3 text-lg font-bold">Mobilier</h2>
        <dl class="grid grid-cols-2 gap-1 text-sm">
            <dt class="text-slate-500">Identifiant</dt>
            <dd>5</dd>
            <dt class="text-slate-500">Nom</dt>
            <dd>Mobilier</dd>
            <dt class="text-slate-500">Description</dt>
            <dd>Meubles de bureau</dd>
        </dl><button type="button" popovertarget="vc5" popovertargetaction="hide"
            class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer mt-2 border">Fermer</button>
    </div>
    <div id="mc5" popover class="m-auto w-[min(92vw,28rem)] rounded-xl border p-5 shadow-xl backdrop:bg-black/50">
        <h2 class="mb-3 text-lg font-bold">Modifier : Mobilier</h2>
        <form action="#" class="space-y-2"><label class="block text-sm">Nom<input
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm" value="Mobilier"
                    required></label><label class="block text-sm">Description<input
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm"
                    value="Meubles de bureau"></label><button
                class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer bg-teal-800 text-white">Enregistrer</button>
        </form><button type="button" popovertarget="mc5" popovertargetaction="hide"
            class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer mt-2 border">Fermer</button>
    </div>
    <div id="vc6" popover class="m-auto w-[min(92vw,28rem)] rounded-xl border p-5 shadow-xl backdrop:bg-black/50">
        <h2 class="mb-3 text-lg font-bold">Jardinage</h2>
        <dl class="grid grid-cols-2 gap-1 text-sm">
            <dt class="text-slate-500">Identifiant</dt>
            <dd>6</dd>
            <dt class="text-slate-500">Nom</dt>
            <dd>Jardinage</dd>
            <dt class="text-slate-500">Description</dt>
            <dd>Outils de jardin (aucun article)</dd>
        </dl><button type="button" popovertarget="vc6" popovertargetaction="hide"
            class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer mt-2 border">Fermer</button>
    </div>
    <div id="mc6" popover class="m-auto w-[min(92vw,28rem)] rounded-xl border p-5 shadow-xl backdrop:bg-black/50">
        <h2 class="mb-3 text-lg font-bold">Modifier : Jardinage</h2>
        <form action="#" class="space-y-2"><label class="block text-sm">Nom<input
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm" value="Jardinage"
                    required></label><label class="block text-sm">Description<input
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm"
                    value="Outils de jardin (aucun article)"></label><button
                class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer bg-teal-800 text-white">Enregistrer</button>
        </form><button type="button" popovertarget="mc6" popovertargetaction="hide"
            class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer mt-2 border">Fermer</button>
    </div>
    <div id="sc6" popover class="m-auto w-[min(92vw,28rem)] rounded-xl border p-5 shadow-xl backdrop:bg-black/50">
        <h2 class="mb-3 text-lg font-bold">Supprimer « Jardinage » ?</h2>
        <form action="#"><button
                class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer bg-red-700 text-white">Supprimer</button>
        </form><button type="button" popovertarget="sc6" popovertargetaction="hide"
            class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer mt-2 border">Fermer</button>
    </div>
    <div id="na" popover class="m-auto w-[min(92vw,28rem)] rounded-xl border p-5 shadow-xl backdrop:bg-black/50">
        <h2 class="mb-3 text-lg font-bold">Ajouter un article</h2>
        <form action="#" class="space-y-2"><label class="block text-sm">Référence<input
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm" value="" required></label><label
                class="block text-sm">Nom<input class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm"
                    value="" required></label><label class="block text-sm">Description<input
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm" value=""></label><label
                class="block text-sm">Prix unitaire (DH)<input
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm" value="" type="number" min="0"
                    step="0.01" required></label><label class="block text-sm">Quantité en stock<input
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm" value="" type="number" min="0"
                    required></label><label class="block text-sm">Date de création<input
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm" value="" type="date"
                    required></label><label class="block text-sm">Catégorie<select
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm" required>
                    <option>Informatique</option>
                    <option>Téléphonie</option>
                    <option>Bureautique</option>
                    <option>Électroménager</option>
                    <option>Mobilier</option>
                    <option>Jardinage</option>
                </select></label><button
                class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer bg-teal-800 text-white">Enregistrer</button>
        </form><button type="button" popovertarget="na" popovertargetaction="hide"
            class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer mt-2 border">Fermer</button>
    </div>
    <div id="nc" popover class="m-auto w-[min(92vw,28rem)] rounded-xl border p-5 shadow-xl backdrop:bg-black/50">
        <h2 class="mb-3 text-lg font-bold">Ajouter une catégorie</h2>
        <form action="#" class="space-y-2"><label class="block text-sm">Nom<input
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm" value="" required></label><label
                class="block text-sm">Description<input
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm" value=""></label><button
                class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer bg-teal-800 text-white">Enregistrer</button>
        </form><button type="button" popovertarget="nc" popovertargetaction="hide"
            class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer mt-2 border">Fermer</button>
    </div>
</body>

</html>