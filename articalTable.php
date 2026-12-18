<?php
    require __DIR__ . '/database.php';
    require __DIR__ . '/SqlQuery.php';
    $articles   = $pdo->query($sql)->fetchAll();

?>

 <?php foreach ($articles as $article): ?>
                    <tr class="border-t Article_ligne">
                        <td class="px-3 py-2"><?= $article['id'] ?></td>
                        <td class="px-3 py-2"><?= $article['reference'] ?></td>
                        <td class="px-3 py-2"><?= $article['nom'] ?></td>
                        <td class="px-3 py-2"><?= $article['categorie'] ?></td>
                        <td class="px-3 py-2"><?= $article['prix'] ?></td>
                        <td class="px-3 py-2"><?= $article['quantite'] ?></td>
                        <td class="whitespace-nowrap px-3 py-2">
                            <button type="button" popovertarget="va<?= $article['id'] ?>"
                                class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer Vdetaills">Voir</button>
                            <a href="modifyModal.php?id=<?= $article['id'] ?>">
                                <button type="button" popovertarget="modifymodal"
                                class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer text-teal-700">Modifier</button>
                            </a>
                             <a href="delete.php?id=<?= $article['id'] ?>">
                                <button type="button"
                                class="rounded-md px-3 py-2 text-sm font-semibold cursor-pointer text-red-700 deletebutton">
                                Supprimer
                            </button>
                            </a>
                                
                        </td>
                    </tr>
<?php endforeach; ?>