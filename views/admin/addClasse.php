<?php
use App\Connection;
use App\FormHelper;

Connection::sessionStarted();

$id = $_SESSION['admin'] ?? null;
if($id === null){
  header('Location: /admin');
  exit;
}

$pdo = Connection::getPDO();
$layout = '../layout/';

// --- LOGIQUE PHP (INCHANGE) ---

if(isset($_POST['addClasse'])){
  if(!empty($_POST['nameClasse'])){
    $ClasseName = htmlentities($_POST['nameClasse']);
    $count = $pdo->query("SELECT COUNT(id) FROM classe WHERE name = '{$ClasseName}'");
    $verify = $count->fetch();
    $number = (int)$verify['COUNT(id)'];
    if($number===0){
        $query = $pdo->prepare('INSERT INTO classe(name) VALUES(?)');
        $statement = $query->execute([$ClasseName]);
        if($statement == true){
          $addClasseSucces = "La nouvelle classe a ete enregistree avec succes !";
        }else{
          $addClasseError = "Erreur lors de l'enregistrement.";
        };
    }else{
      $addClasseError = "Cette classe existe deja ({$number} fois) !";
    }
  }else{
    $addClasseError = "Veuillez nommer la classe";
  }
}

if(isset($_POST['modifyClasse'])){
  if(!empty($_POST['nameModifyClasse'])){
    $ClasseName = htmlentities($_POST['nameModifyClasse']);
    $classeId =(int) (htmlentities($_POST['idClasse']));
        $query = $pdo->prepare("UPDATE classe SET name = ? WHERE id = $classeId");
        $statement = $query->execute([$ClasseName]);
        if($statement == true){
          $modifyClasseSucces = "Modification effectuee avec succes !";
        }else{
          $modifyClasseError = "Erreur lors de la modification.";
        };
  }else{
    $errorModify = "Vous n'avez pas nomme la classe.";
  }
}

if(isset($_POST['deleteClasse'])){
  $nameDelete = htmlentities($_POST['nameDeleteClasse']);
  $idDelete = (int)(htmlentities($_POST['idDeleteClasse']));
  $count = $pdo->query("SELECT COUNT(id) FROM classe WHERE name = '{$nameDelete}' ");
  $verify = $count->fetch();
  $number = (int)$verify['COUNT(id)'];
  if($number !==0){
    $queryDelete = $pdo->prepare("DELETE FROM classe WHERE id = ? ");
    $statement = $queryDelete->execute([$idDelete]);
    if($statement === true){
      $deleteSuccess = "La classe {$nameDelete} a ete supprimee.";
    }else{
      $errorDelete = "Impossible de supprimer la classe.";
    }
  }else{
    $errorDelete = "Impossible de supprimer : la classe n'existe pas.";
  }
}

// Recuperation des donnees
$queryClasse = $pdo->query("SELECT * FROM classe ORDER BY name ASC");
$queryClasse->setFetchMode(PDO::FETCH_ASSOC);
$allClasse = $queryClasse->fetchAll();

// Pour le menu sidebar
$Queryclasses = $pdo->query("SELECT * FROM  classe");
$Queryclasses->setFetchMode(PDO::FETCH_ASSOC);
$Classes = $Queryclasses->fetchAll();
$adminName = $pdo->query("SELECT name FROM admin WHERE id = $id")->fetch();

$pageTitle = 'Gestion des Classes | Admin';
$headerTitle = 'Gestion des Classes';
$activeMain = 'settings';
$activeSub = 'settings-classe';
$mainClass = 'flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6 lg:p-8';
$showLoader = true;

ob_start();
?>
<div class="space-y-4 mb-6">
    <?php if(!empty($addClasseSucces) || !empty($modifyClasseSucces) || !empty($deleteSuccess)): ?>
        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-md shadow-sm flex justify-between items-center" x-data="{show: true}" x-show="show">
            <div class="flex items-center">
                <svg class="h-6 w-6 text-green-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <p class="text-green-700 font-medium">
                    <?= $addClasseSucces ?? $modifyClasseSucces ?? $deleteSuccess ?>
                </p>
            </div>
            <button @click="show = false" class="text-green-500 hover:text-green-700">&times;</button>
        </div>
    <?php endif; ?>

    <?php if(!empty($addClasseError) || !empty($modifyClasseError) || !empty($errorDelete) || !empty($errorModify)): ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-md shadow-sm flex justify-between items-center" x-data="{show: true}" x-show="show">
            <div class="flex items-center">
                <svg class="h-6 w-6 text-red-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <p class="text-red-700 font-medium">
                    <?= $addClasseError ?? $modifyClasseError ?? $errorDelete ?? $errorModify ?>
                </p>
            </div>
            <button @click="show = false" class="text-red-500 hover:text-red-700">&times;</button>
        </div>
    <?php endif; ?>
</div>

<div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
    <p class="text-slate-500">Liste des classes disponibles dans l'etablissement.</p>
    
    <div x-data="{ open: false }">
        <button @click="open = true" class="bg-primary hover:bg-primaryDark text-white px-5 py-2.5 rounded-lg shadow-sm flex items-center gap-2 transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            Nouvelle Classe
        </button>

        <div x-show="open" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="open = false" aria-hidden="true"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                    <form action="" method="post">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-primary/20 sm:mx-0 sm:h-10 sm:w-10">
                                    <svg class="h-6 w-6 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                                </div>
                                <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Ajouter une classe</h3>
                                    <div class="mt-4">
                                        <label for="nameClasse" class="block text-sm font-medium text-gray-700 mb-1">Nom de la classe</label>
                                        <input type="text" name="nameClasse" id="nameClasse" placeholder="Ex: Terminale C" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary border p-2" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="submit" name="addClasse" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-primary text-base font-medium text-white hover:bg-primaryDark focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">Enregistrer</button>
                            <button type="button" @click="open = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Annuler</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom de la Classe</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php if(!empty($allClasse)): ?>
                    <?php foreach($allClasse as $classe): ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            #<?= $classe['id'] ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900"><?= $classe['name'] ?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end gap-3">
                                
                                <div x-data="{ openModify: false }">
                                    <button @click="openModify = true" class="text-primary hover:text-primaryDark bg-primary/10 p-2 rounded-full hover:bg-primary/20 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                    </button>

                                    <div x-show="openModify" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="text-align: left;">
                                        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                            <div class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="openModify = false"></div>
                                            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
                                            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                                                <form action="" method="post">
                                                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                                        <h3 class="text-lg font-medium text-gray-900 mb-4">Modifier la classe</h3>
                                                        <input type="text" name="nameModifyClasse" value="<?= $classe['name'] ?>" class="w-full border border-gray-300 rounded-md p-2 focus:ring-primary focus:border-primary">
                                                        <input type="hidden" name="idClasse" value="<?= $classe['id'] ?>">
                                                    </div>
                                                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                                        <button type="submit" name="modifyClasse" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-primary text-base font-medium text-white hover:bg-primaryDark sm:ml-3 sm:w-auto sm:text-sm">Sauvegarder</button>
                                                        <button type="button" @click="openModify = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Annuler</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div x-data="{ openDelete: false }">
                                    <button @click="openDelete = true" class="text-red-600 hover:text-red-900 bg-red-50 p-2 rounded-full hover:bg-red-100 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>

                                    <div x-show="openDelete" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="text-align: left;">
                                        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                            <div class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="openDelete = false"></div>
                                            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
                                            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                                                <form action="" method="post">
                                                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                                        <div class="sm:flex sm:items-start">
                                                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                                                <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                                            </div>
                                                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                                                <h3 class="text-lg leading-6 font-medium text-gray-900">Supprimer la classe</h3>
                                                                <div class="mt-2">
                                                                    <p class="text-sm text-gray-500">Etes-vous sur de vouloir supprimer la classe <strong><?= $classe['name'] ?></strong> ? Cette action est irreversible.</p>
                                                                </div>
                                                                <input type="hidden" name="idDeleteClasse" value="<?= $classe['id'] ?>">
                                                                <input type="hidden" name="nameDeleteClasse" value="<?= $classe['name'] ?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                                        <button type="submit" name="deleteClasse" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 sm:ml-3 sm:w-auto sm:text-sm">Supprimer</button>
                                                        <button type="button" @click="openDelete = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Annuler</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </td>
                    </tr>
                    <?php endforeach ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="px-6 py-12 text-center text-gray-500">
                            Aucune classe trouvee. Commencez par en ajouter une.
                        </td>
                    </tr>
                <?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/_layout.php';

