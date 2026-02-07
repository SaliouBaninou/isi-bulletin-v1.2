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

// --- LOGIQUE PHP ---

if(isset($_POST['addLevel'])){
  if(!empty($_POST['nameLevel'])){
    $LevelName = htmlentities($_POST['nameLevel']);
    $count = $pdo->query("SELECT COUNT(id) FROM levels WHERE name = '{$LevelName}'");
    $verify = $count->fetch();
    $number = (int)$verify['COUNT(id)'];
    if($number===0){
        $query = $pdo->prepare('INSERT INTO levels(name) VALUES(?)');
        $statement = $query->execute([$LevelName]);
        if($statement == true){
          $addLevelSucces = "Le nouveau niveau a ete enregistre avec succes !";
        }else{
          $addLevelError = "Erreur lors de l'enregistrement du niveau.";
        };
    }else{
      $addLevelError = "Ce niveau existe deja ({$number} fois) !";
    }
  }else{
    $addLevelError = "Veuillez nommer ce niveau.";
  }
}

if(isset($_POST['modifyLevel'])){
  if(!empty($_POST['nameModifyLevel'])){
    $LevelName = htmlentities($_POST['nameModifyLevel']);
    $levelId =(int) (htmlentities($_POST['idLevel']));
    $query = $pdo->prepare("UPDATE levels SET name = ? WHERE id = ?");
    $statement = $query->execute([$LevelName, $levelId]);
    if($statement == true){
      $modifyLevelSucces = "Modification du niveau effectuee avec succes !";
    }else{
      $modifyLevelError = "Erreur de modification du niveau.";
    };
  }else{
    $errorModify = "Erreur : Vous n'avez pas nomme le niveau.";
  }
}

if(isset($_POST['deleteLevel'])){
  $nameDelete = htmlentities($_POST['nameDeleteLevel']);
  $idDelete = (int)(htmlentities($_POST['idDeleteLevel']));
  $count = $pdo->query("SELECT COUNT(id) FROM levels WHERE id = {$idDelete}");
  $verify = $count->fetch();
  if((int)$verify['COUNT(id)'] !== 0){
    $queryDelete = $pdo->prepare("DELETE FROM levels WHERE id = ? ");
    $statement = $queryDelete->execute([$idDelete]);
    if($statement === true){
      $deleteSuccess = "Le niveau {$nameDelete} a ete supprime.";
    }else{
      $errorDelete = "Impossible de supprimer le niveau.";
    }
  }else{
    $errorDelete = "Impossible de supprimer : ce niveau n'existe pas.";
  }
}

$queryLevel = $pdo->query("SELECT * FROM levels ORDER BY id DESC");
$allLevel = $queryLevel->fetchAll(PDO::FETCH_ASSOC);

$Queryclasses = $pdo->query("SELECT * FROM classe");
$Classes = $Queryclasses->fetchAll(PDO::FETCH_ASSOC);

$adminName = $pdo->query("SELECT name FROM admin WHERE id = $id")->fetch();

$pageTitle = 'Gestion des Niveaux | Admin';
$headerTitle = 'Gestion des Niveaux';
$activeMain = 'settings';
$activeSub = 'settings-level';
$mainClass = 'flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6 lg:p-8';
$showLoader = true;

ob_start();
?>
<div class="mb-6">
    <?php if(!empty($addLevelSucces) || !empty($modifyLevelSucces) || !empty($deleteSuccess)): ?>
        <div class="p-4 mb-4 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-xl flex items-center justify-between" x-data="{ show: true }" x-show="show">
            <span><?= $addLevelSucces ?? $modifyLevelSucces ?? $deleteSuccess ?></span>
            <button @click="show = false" class="text-xl">&times;</button>
        </div>
    <?php endif; ?>
    
    <?php if(!empty($addLevelError) || !empty($modifyLevelError) || !empty($errorDelete) || !empty($errorModify)): ?>
        <div class="p-4 mb-4 bg-red-50 text-red-700 border border-red-200 rounded-xl flex items-center justify-between" x-data="{ show: true }" x-show="show">
            <span><?= $addLevelError ?? $modifyLevelError ?? $errorDelete ?? $errorModify ?></span>
            <button @click="show = false" class="text-xl">&times;</button>
        </div>
    <?php endif; ?>
</div>

<div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
    <div>
        <h2 class="text-lg font-medium text-slate-600">Liste des niveaux academiques</h2>
    </div>
    
    <div x-data="{ modalAdd: false }">
        <button @click="modalAdd = true" class="bg-primary hover:bg-primaryDark text-white px-5 py-2.5 rounded-lg shadow-sm flex items-center gap-2 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Ajouter un niveau
        </button>

        <div x-show="modalAdd" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
            <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6 animate-in fade-in zoom-in duration-200" @click.away="modalAdd = false">
                <h3 class="text-xl font-bold mb-4">Nouveau Niveau</h3>
                <form action="" method="post" class="space-y-4">
                    <input type="text" name="nameLevel" placeholder="Ex: Licence 1, Master 2..." class="w-full border border-slate-300 rounded-lg p-3 focus:ring-2 focus:ring-primary outline-none" required>
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="modalAdd = false" class="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-lg transition">Annuler</button>
                        <button type="submit" name="addLevel" class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-primaryDark transition">Confirmer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-xs font-semibold">
            <tr>
                <th class="px-6 py-4">ID</th>
                <th class="px-6 py-4">Nom du niveau</th>
                <th class="px-6 py-4 text-center">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php if(!empty($allLevel)): foreach($allLevel as $level): ?>
            <tr class="hover:bg-slate-50/50 transition">
                <td class="px-6 py-4 text-slate-400 font-mono text-sm">#<?= $level['id'] ?></td>
                <td class="px-6 py-4 font-medium"><?= $level['name'] ?></td>
                <td class="px-6 py-4">
                    <div class="flex justify-center gap-2">
                        <div x-data="{ modalEdit: false }">
                            <button @click="modalEdit = true" class="p-2 text-primary hover:bg-primary/10 rounded-lg transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </button>
                            <div x-show="modalEdit" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm text-left">
                                <div class="bg-white rounded-2xl p-6 max-w-md w-full">
                                    <h3 class="text-xl font-bold mb-4">Modifier Niveau</h3>
                                    <form action="" method="post" class="space-y-4">
                                        <input type="hidden" name="idLevel" value="<?= $level['id'] ?>">
                                        <input type="text" name="nameModifyLevel" value="<?= $level['name'] ?>" class="w-full border border-slate-300 rounded-lg p-3 outline-none focus:ring-2 focus:ring-primary" required>
                                        <div class="flex justify-end gap-3 pt-2">
                                            <button type="button" @click="modalEdit = false" class="px-4 py-2">Annuler</button>
                                            <button type="submit" name="modifyLevel" class="bg-primary text-white px-6 py-2 rounded-lg">Modifier</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div x-data="{ modalDelete: false }">
                            <button @click="modalDelete = true" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                            <div x-show="modalDelete" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm text-left">
                                <div class="bg-white rounded-2xl p-6 max-w-md w-full">
                                    <div class="w-12 h-12 bg-red-100 text-red-600 rounded-full flex items-center justify-center mb-4">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    </div>
                                    <h3 class="text-xl font-bold mb-2 text-slate-900">Confirmer la suppression</h3>
                                    <p class="text-slate-500 mb-6">Etes-vous sur de vouloir supprimer le niveau <strong><?= $level['name'] ?></strong> ? Cette action est definitive.</p>
                                    <form action="" method="post" class="flex justify-end gap-3">
                                        <input type="hidden" name="idDeleteLevel" value="<?= $level['id'] ?>">
                                        <input type="hidden" name="nameDeleteLevel" value="<?= $level['name'] ?>">
                                        <button type="button" @click="modalDelete = false" class="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-lg">Annuler</button>
                                        <button type="submit" name="deleteLevel" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700">Supprimer</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
            <?php endforeach; else: ?>
            <tr>
                <td colspan="3" class="px-6 py-12 text-center text-slate-400">Aucun niveau disponible.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/_layout.php';

