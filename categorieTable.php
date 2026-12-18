<?php
    require __DIR__ . '/database.php';
    require __DIR__ . '/SqlQuery.php';
    $categories = $pdo->query($sqlCategorie)->fetchAll();
    foreach($categories as $cat){
    }
?>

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
                class="text-xs text-slate-500"><?= $categorie['statut_categorie'] ?></span></td>
    </tr>
<?php endforeach; ?>