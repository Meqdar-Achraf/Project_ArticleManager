<?php

?>


<?php require __DIR__ . '/header.php'; ?>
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
                    <?php include __DIR__ . '/articalTable.php'; ?>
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
                    <?php include __DIR__ . '/categorieTable.php'; ?>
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
    <div id="<?= $article['id'] ?>" popover class="m-auto w-[min(92vw,28rem)] rounded-xl border p-5 shadow-xl backdrop:bg-black/50">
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