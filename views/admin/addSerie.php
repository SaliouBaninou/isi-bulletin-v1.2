<?php
use App\Connection;
use App\FormHelper;

Connection::sessionStarted();

$id = $_SESSION['admin'] ?? null;
if($id === null){
  header('Location: /admin');
  exit;
}
$layout = '../layout/';

$pdo = Connection::getPDO();

// --- LOGIQUE PHP SERIES ---

if(isset($_POST['addSerie'])){
  if(!empty($_POST['nameSerie'])){
    $SerieName = htmlentities($_POST['nameSerie']);
    $count = $pdo->query("SELECT COUNT(id) FROM series WHERE name = '{$SerieName}'");
    $verify = $count->fetch();
    $number = (int)$verify['COUNT(id)'];
    if($number===0){
        $query = $pdo->prepare('INSERT INTO series(name) VALUES(?)');
        $statement = $query->execute([$SerieName]);
        if($statement == true){
          $addSerieSucces = "La nouvelle serie a ete enregistree avec succes !";
        }else{
          $addSerieError = "Erreur lors de l'enregistrement de la serie.";
        };
    }else{
      $addSerieError = "Cette serie existe deja !";
    }
  }else{
    $addSerieError = "Veuillez nommer cette serie.";
  }
}

if(isset($_POST['modifySerie'])){
  if(!empty($_POST['nameModifySerie'])){
    $SerieName = htmlentities($_POST['nameModifySerie']);
    $serieId =(int) (htmlentities($_POST['idSerie']));
    $query = $pdo->prepare("UPDATE series SET name = ? WHERE id = ?");
    $statement = $query->execute([$SerieName, $serieId]);
    if($statement == true){
      $modifySerieSucces = "Modification effectuee avec succes !";
    }else{
      $modifySerieError = "Erreur de modification.";
    };
  }else{
    $errorModify = "Veuillez donner un nom a la serie.";
  }
}

if(isset($_POST['deleteSerie'])){
  $nameDelete = htmlentities($_POST['nameDeleteSerie']);
  $idDelete = (int)(htmlentities($_POST['idDeleteSerie']));
  $queryDelete = $pdo->prepare("DELETE FROM series WHERE id = ? ");
  $statement = $queryDelete->execute([$idDelete]);
  if($statement === true){
    $deleteSuccess = "La serie {$nameDelete} a ete supprimee.";
  }else{
    $errorDelete = "Impossible de supprimer la serie {$nameDelete}.";
  }
}

$querySerie = $pdo->query("SELECT * FROM series ORDER BY name ASC");
$allSerie = $querySerie->fetchAll(PDO::FETCH_ASSOC);

$Queryclasses = $pdo->query("SELECT * FROM classe");
$Classes = $Queryclasses->fetchAll(PDO::FETCH_ASSOC);

$adminName = $pdo->query("SELECT name FROM admin WHERE id = $id")->fetch();

$pageTitle = 'Series Bac | Admin';
$headerTitle = 'Series du Baccalaureat';
$activeMain = 'settings';
$activeSub = 'settings-serie';
$mainClass = 'flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6 lg:p-8';
$showLoader = true;

ob_start();
?>
<div class="mb-6">
    <?php if(!empty($addSerieSucces) || !empty($modifySerieSucces) || !empty($deleteSuccess)): ?>
        <div class="p-4 mb-4 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-xl flex items-center justify-between" x-data="{ show: true }" x-show="show">
            <span class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                <?= $addSerieSucces ?? $modifySerieSucces ?? $deleteSuccess ?>
            </span>
            <button @click="show = false" class="text-xl">&times;</button>
        </div>
    <?php endif; ?>
    
    <?php if(!empty($addSerieError) || !empty($modifySerieError) || !empty($errorDelete) || !empty($errorModify)): ?>
        <div class="p-4 mb-4 bg-red-50 text-red-700 border border-red-200 rounded-xl flex items-center justify-between" x-data="{ show: true }" x-show="show">
            <span><?= $addSerieError ?? $modifySerieError ?? $errorDelete ?? $errorModify ?></span>
            <button @click="show = false" class="text-xl">&times;</button>
        </div>
    <?php endif; ?>
</div>

<div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
    <p class="text-slate-500">Gerez les differentes series de baccalaureat acceptees.</p>
    
    <div x-data="{ modalAdd: false }">
        <button @click="modalAdd = true" class="bg-primary hover:bg-primaryDark text-white px-6 py-2.5 rounded-lg shadow-sm flex items-center gap-2 transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouvelle Serie
        </button>

        <div x-show="modalAdd" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
            <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6 animate-in fade-in zoom-in duration-200" @click.away="modalAdd = false">
                <h3 class="text-xl font-bold mb-4">Ajouter une serie</h3>
                <form action="" method="post" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nom de la serie</label>
                        <input type="text" name="nameSerie" placeholder="Ex: Serie S1, G, L..." class="w-full border border-slate-300 rounded-lg p-3 focus:ring-2 focus:ring-primary outline-none transition" required>
                    </div>
                    <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                        <button type="button" @click="modalAdd = false" class="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-lg transition">Annuler</button>
                        <button type="submit" name="addSerie" class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-primaryDark shadow-md transition">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-xs font-bold tracking-wider">
            <tr>
                <th class="px-6 py-4">ID</th>
                <th class="px-6 py-4">Serie</th>
                <th class="px-6 py-4 text-center">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php if(!empty($allSerie)): foreach($allSerie as $serie): ?>
            <tr class="hover:bg-slate-50/50 transition">
                <td class="px-6 py-4 text-slate-400 font-mono text-sm">#<?= $serie['id'] ?></td>
                <td class="px-6 py-4 font-semibold text-slate-700"><?= $serie['name'] ?></td>
                <td class="px-6 py-4">
                    <div class="flex justify-center gap-3">
                        <div x-data="{ modalEdit: false }">
                            <button @click="modalEdit = true" class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-lg transition" title="Modifier">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </button>
                            <div x-show="modalEdit" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
                                <div class="bg-white rounded-2xl p-6 max-w-md w-full shadow-2xl">
                                    <h3 class="text-xl font-bold mb-4">Modifier la serie</h3>
                                    <form action="" method="post" class="space-y-4 text-left">
                                        <input type="hidden" name="idSerie" value="<?= $serie['id'] ?>">
                                        <input type="text" name="nameModifySerie" value="<?= $serie['name'] ?>" class="w-full border border-slate-300 rounded-lg p-3 outline-none focus:ring-2 focus:ring-primary" required>
                                        <div class="flex justify-end gap-3 pt-4 border-t">
                                            <button type="button" @click="modalEdit = false" class="px-4 py-2 text-slate-600">Annuler</button>
                                            <button type="submit" name="modifySerie" class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700">Mettre a jour</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div x-data="{ modalDelete: false }">
                            <button @click="modalDelete = true" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Supprimer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                            <div x-show="modalDelete" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
                                <div class="bg-white rounded-2xl p-8 max-w-md w-full shadow-2xl text-center">
                                    <div class="mx-auto w-16 h-16 bg-red-100 text-red-600 rounded-full flex items-center justify-center mb-4">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    </div>
                                    <h3 class="text-xl font-bold mb-2">Supprimer la serie ?</h3>
                                    <p class="text-slate-500 mb-6">Voulez-vous vraiment supprimer la serie <strong><?= $serie['name'] ?></strong> ?</p>
                                    <form action="" method="post" class="flex justify-center gap-3">
                                        <input type="hidden" name="idDeleteSerie" value="<?= $serie['id'] ?>">
                                        <input type="hidden" name="nameDeleteSerie" value="<?= $serie['name'] ?>">
                                        <button type="button" @click="modalDelete = false" class="px-6 py-2 text-slate-500 font-medium">Annuler</button>
                                        <button type="submit" name="deleteSerie" class="bg-red-600 text-white px-8 py-2 rounded-lg hover:bg-red-700 shadow-lg shadow-red-200 transition">Supprimer</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
            <?php endforeach; else: ?>
            <tr>
                <td colspan="3" class="px-6 py-16 text-center text-slate-400">
                    <svg class="w-12 h-12 mx-auto mb-3 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                    Aucune serie enregistree pour le moment.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/_layout.php';

