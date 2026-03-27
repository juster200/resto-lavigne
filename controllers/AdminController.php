<?php
// AUTO-COMMENT: Fichier controllers\AdminController.php - logique PHP / vue.
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/BaseController.php';
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/../models/Product.php';
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/../models/Order.php';
 // IMPORTANT: charge une dependance necessaire avant execution.
require_once __DIR__ . '/../models/Reservation.php';

class AdminController extends BaseController
{
    private function getUploadDirectory()
    {
        $dir = BASE_PATH . '/public/assets/image';
 // IMPORTANT: controle une condition critique de validation/securite.
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        return $dir;
    }

    private function sanitizeFileBaseName($name)
    {
        $base = strtolower((string) pathinfo($name, PATHINFO_FILENAME));
        $base = preg_replace('/[^a-z0-9_-]+/i', '-', $base);
        $base = trim((string) $base, '-_');
        return $base !== '' ? $base : 'produit';
    }

    private function resolveProductImageName($required, $currentImage = '')
    {
        $manualImage = trim($_POST['img'] ?? '');
        $file = $_FILES['image_file'] ?? null;

 // IMPORTANT: controle une condition critique de validation/securite.
        if (is_array($file) && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $errorCode = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
 // IMPORTANT: controle une condition critique de validation/securite.
            if ($errorCode !== UPLOAD_ERR_OK) {
                return ['ok' => false, 'error' => 'Echec du televersement de l image.'];
            }

            $tmpPath = $file['tmp_name'] ?? '';
 // IMPORTANT: controle une condition critique de validation/securite.
            if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
                return ['ok' => false, 'error' => 'Fichier image invalide.'];
            }

            $maxSize = 5 * 1024 * 1024;
            $size = (int) ($file['size'] ?? 0);
 // IMPORTANT: controle une condition critique de validation/securite.
            if ($size <= 0 || $size > $maxSize) {
                return ['ok' => false, 'error' => 'Image trop volumineuse (max 5 Mo).'];
            }

            $originalName = (string) ($file['name'] ?? '');
            $extension = strtolower((string) pathinfo($originalName, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
 // IMPORTANT: controle une condition critique de validation/securite.
            if (!in_array($extension, $allowed, true)) {
                return ['ok' => false, 'error' => 'Format image non supporte.'];
            }

            $finfo = @finfo_open(FILEINFO_MIME_TYPE);
 // IMPORTANT: controle une condition critique de validation/securite.
            if ($finfo !== false) {
                $mime = (string) finfo_file($finfo, $tmpPath);
                finfo_close($finfo);
                $allowedMime = [
                    'jpg' => ['image/jpeg'],
                    'jpeg' => ['image/jpeg'],
                    'png' => ['image/png'],
                    'webp' => ['image/webp'],
                    'gif' => ['image/gif'],
                    'svg' => ['image/svg+xml', 'text/plain', 'application/xml'],
                ];
 // IMPORTANT: controle une condition critique de validation/securite.
                if (!in_array($mime, $allowedMime[$extension], true)) {
                    return ['ok' => false, 'error' => 'Type MIME image non valide.'];
                }
            }

            $baseName = $this->sanitizeFileBaseName($originalName);
            try {
 // IMPORTANT: genere un token aleatoire pour un nom de fichier unique.
                $token = bin2hex(random_bytes(4));
            } catch (Exception $e) {
                $token = (string) mt_rand(100000, 999999);
            }
            $filename = $baseName . '-' . date('YmdHis') . '-' . $token . '.' . $extension;
            $targetPath = $this->getUploadDirectory() . '/' . $filename;

 // IMPORTANT: controle une condition critique de validation/securite.
            if (!@move_uploaded_file($tmpPath, $targetPath)) {
                return ['ok' => false, 'error' => 'Impossible de sauvegarder l image televersee.'];
            }

            return ['ok' => true, 'filename' => $filename];
        }

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($manualImage !== '') {
            return ['ok' => true, 'filename' => $manualImage];
        }

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($currentImage !== '') {
            return ['ok' => true, 'filename' => $currentImage];
        }

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($required) {
            return ['ok' => false, 'error' => 'Veuillez televerser une image ou saisir un nom d image.'];
        }

        return ['ok' => true, 'filename' => ''];
    }

    private function allowedStatuses()
    {
        return ['en_attente', 'validee', 'rejetee'];
    }

    private function normalizeStatus($status)
    {
        $status = trim((string) $status);
 // IMPORTANT: controle une condition critique de validation/securite.
        if (!in_array($status, $this->allowedStatuses(), true)) {
            return 'en_attente';
        }
        return $status;
    }

    private function getAvailableImageNames()
    {
        $images = [];
        foreach (available_asset_images() as $relative) {
            $images[] = basename($relative);
        }

        $images = array_values(array_unique($images));
        sort($images);
        return $images;
    }

    public function dashboard()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas administrateur.
        $this->requireAdmin();

        $productModel = new Product();
        $orderModel = new Order();
        $reservationModel = new Reservation();

        $products = $productModel->getAllWithPrice();
        $orders = $orderModel->getAllWithUsers();
        $reservations = $reservationModel->getAllWithUsers();

        $orderStats = $orderModel->getStats();
        $reservationStats = $reservationModel->getStats();

 // IMPORTANT: rend la vue finale avec les donnees preparees.
        $this->render('admin/dashboard', [
            'title' => 'Administration - LA VIGNE',
            'products' => $products,
            'orders' => $orders,
            'reservations' => $reservations,
            'orderStats' => $orderStats,
            'reservationStats' => $reservationStats,
        ]);
    }

    public function addProductForm()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas administrateur.
        $this->requireAdmin();

 // IMPORTANT: rend la vue finale avec les donnees preparees.
        $this->render('admin/product_form', [
            'title' => 'Ajout produit - Administration',
            'mode' => 'create',
            'product' => [
                'id' => null,
                'name' => '',
                'price' => '',
                'img' => '',
            ],
            'availableImages' => $this->getAvailableImageNames(),
        ]);
    }

    public function addProduct()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas administrateur.
        $this->requireAdmin();

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('admin_add_product'));
        }

        $name = trim($_POST['name'] ?? '');
        $price = (int) ($_POST['price'] ?? 0);
        $imgResult = $this->resolveProductImageName(true);
        $img = (string) ($imgResult['filename'] ?? '');

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($name === '' || $price <= 0 || !$imgResult['ok']) {
            $error = $imgResult['ok'] ? 'Tous les champs sont obligatoires.' : (string) ($imgResult['error'] ?? 'Image invalide.');
 // IMPORTANT: rend la vue finale avec les donnees preparees.
            $this->render('admin/product_form', [
                'title' => 'Ajout produit - Administration',
                'mode' => 'create',
                'error' => $error,
                'product' => [
                    'id' => null,
                    'name' => $name,
                    'price' => $price > 0 ? $price : '',
                    'img' => trim($_POST['img'] ?? ''),
                ],
                'availableImages' => $this->getAvailableImageNames(),
            ]);
            return;
        }

        $productModel = new Product();
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($productModel->create($name, $price, $img)) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('success', 'Produit ajoute avec succes.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('admin'));
        }

 // IMPORTANT: rend la vue finale avec les donnees preparees.
        $this->render('admin/product_form', [
            'title' => 'Ajout produit - Administration',
            'mode' => 'create',
            'error' => 'Erreur lors de l ajout du produit.',
            'product' => [
                'id' => null,
                'name' => $name,
                'price' => $price > 0 ? $price : '',
                'img' => $img,
            ],
            'availableImages' => $this->getAvailableImageNames(),
        ]);
    }

    public function editProductForm()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas administrateur.
        $this->requireAdmin();

        $id = (int) ($_GET['id'] ?? 0);
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($id <= 0) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Produit invalide.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('admin'));
        }

        $productModel = new Product();
        $product = $productModel->find($id);

 // IMPORTANT: controle une condition critique de validation/securite.
        if (!$product) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Produit introuvable.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('admin'));
        }

 // IMPORTANT: rend la vue finale avec les donnees preparees.
        $this->render('admin/product_form', [
            'title' => 'Modification produit - Administration',
            'mode' => 'edit',
            'product' => $product,
            'availableImages' => $this->getAvailableImageNames(),
        ]);
    }

    public function updateProduct()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas administrateur.
        $this->requireAdmin();

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('admin'));
        }

        $id = (int) ($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $price = (int) ($_POST['price'] ?? 0);
        $currentImage = trim($_POST['current_img'] ?? '');
        $imgResult = $this->resolveProductImageName(false, $currentImage);
        $img = (string) ($imgResult['filename'] ?? '');

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($id <= 0 || $name === '' || $price <= 0 || !$imgResult['ok'] || $img === '') {
            $error = !$imgResult['ok'] ? (string) ($imgResult['error'] ?? 'Image invalide.') : 'Tous les champs sont obligatoires.';
 // IMPORTANT: rend la vue finale avec les donnees preparees.
            $this->render('admin/product_form', [
                'title' => 'Modification produit - Administration',
                'mode' => 'edit',
                'error' => $error,
                'product' => [
                    'id' => $id,
                    'name' => $name,
                    'price' => $price > 0 ? $price : '',
                    'img' => trim($_POST['img'] ?? $currentImage),
                ],
                'availableImages' => $this->getAvailableImageNames(),
            ]);
            return;
        }

        $productModel = new Product();
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($productModel->updateProduct($id, $name, $price, $img)) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('success', 'Produit modifie avec succes.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('admin'));
        }

 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
        $this->setFlash('error', 'Erreur lors de la modification du produit.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
        $this->redirect(route_url('admin_edit_product', ['id' => $id]));
    }

    public function deleteProduct()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas administrateur.
        $this->requireAdmin();

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('admin'));
        }

        $id = (int) ($_POST['id'] ?? 0);
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($id <= 0) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Produit invalide.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('admin'));
        }

        $productModel = new Product();
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($productModel->delete($id)) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('success', 'Produit supprime.');
        } else {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Impossible de supprimer ce produit.');
        }

 // IMPORTANT: redirection immediate pour terminer le flux courant.
        $this->redirect(route_url('admin'));
    }

    public function editOrderForm()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas administrateur.
        $this->requireAdmin();

        $id = (int) ($_GET['id'] ?? 0);
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($id <= 0) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Commande invalide.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('admin'));
        }

        $orderModel = new Order();
        $order = $orderModel->find($id);

 // IMPORTANT: controle une condition critique de validation/securite.
        if (!$order) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Commande introuvable.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('admin'));
        }

 // IMPORTANT: rend la vue finale avec les donnees preparees.
        $this->render('admin/order_form', [
            'title' => 'Modification commande - Administration',
            'order' => $order,
            'statuses' => $this->allowedStatuses(),
        ]);
    }

    public function updateOrder()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas administrateur.
        $this->requireAdmin();

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('admin'));
        }

        $id = (int) ($_POST['id'] ?? 0);
        $adresse = trim($_POST['adresse'] ?? '');
        $precisom = trim($_POST['precisom'] ?? '');
        $status = $this->normalizeStatus($_POST['status'] ?? 'en_attente');

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($id <= 0 || $adresse === '' || $precisom === '') {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Donnees de commande invalides.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('admin_edit_order', ['id' => $id]));
        }

        $orderModel = new Order();
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($orderModel->updateOrder($id, $adresse, $precisom, $status)) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('success', 'Commande mise a jour.');
        } else {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Erreur lors de la mise a jour de la commande.');
        }

 // IMPORTANT: redirection immediate pour terminer le flux courant.
        $this->redirect(route_url('admin'));
    }

    public function setOrderStatus()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas administrateur.
        $this->requireAdmin();

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('admin'));
        }

        $id = (int) ($_POST['id'] ?? 0);
        $status = $this->normalizeStatus($_POST['status'] ?? 'en_attente');

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($id <= 0) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Commande invalide.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('admin'));
        }

        $orderModel = new Order();
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($orderModel->updateStatus($id, $status)) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('success', 'Statut commande mis a jour.');
        } else {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Impossible de mettre a jour le statut de la commande.');
        }

 // IMPORTANT: redirection immediate pour terminer le flux courant.
        $this->redirect(route_url('admin'));
    }

    public function deleteOrder()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas administrateur.
        $this->requireAdmin();

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('admin'));
        }

        $id = (int) ($_POST['id'] ?? 0);
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($id <= 0) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Commande invalide.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('admin'));
        }

        $orderModel = new Order();
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($orderModel->delete($id)) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('success', 'Commande supprimee.');
        } else {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Impossible de supprimer cette commande.');
        }

 // IMPORTANT: redirection immediate pour terminer le flux courant.
        $this->redirect(route_url('admin'));
    }

    public function editReservationForm()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas administrateur.
        $this->requireAdmin();

        $id = (int) ($_GET['id'] ?? 0);
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($id <= 0) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Reservation invalide.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('admin'));
        }

        $reservationModel = new Reservation();
        $reservation = $reservationModel->find($id);

 // IMPORTANT: controle une condition critique de validation/securite.
        if (!$reservation) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Reservation introuvable.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('admin'));
        }

 // IMPORTANT: rend la vue finale avec les donnees preparees.
        $this->render('admin/reservation_form', [
            'title' => 'Modification reservation - Administration',
            'reservation' => $reservation,
            'statuses' => $this->allowedStatuses(),
        ]);
    }

    public function updateReservation()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas administrateur.
        $this->requireAdmin();

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('admin'));
        }

        $id = (int) ($_POST['id'] ?? 0);
        $type = trim($_POST['type_r'] ?? '');
        $place = (int) ($_POST['place'] ?? 0);
        $occasion = trim($_POST['occasion'] ?? '');
        $jours = trim($_POST['jours'] ?? '');
        $heure = trim($_POST['heure'] ?? '');
        $status = $this->normalizeStatus($_POST['status'] ?? 'en_attente');

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($id <= 0 || $type === '' || $place <= 0 || $occasion === '' || $jours === '' || $heure === '') {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Donnees de reservation invalides.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('admin_edit_reservation', ['id' => $id]));
        }

        $reservationModel = new Reservation();
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($reservationModel->updateReservation($id, $type, $place, $occasion, $jours, $heure, $status)) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('success', 'Reservation mise a jour.');
        } else {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Erreur lors de la mise a jour de la reservation.');
        }

 // IMPORTANT: redirection immediate pour terminer le flux courant.
        $this->redirect(route_url('admin'));
    }

    public function setReservationStatus()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas administrateur.
        $this->requireAdmin();

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('admin'));
        }

        $id = (int) ($_POST['id'] ?? 0);
        $status = $this->normalizeStatus($_POST['status'] ?? 'en_attente');

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($id <= 0) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Reservation invalide.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('admin'));
        }

        $reservationModel = new Reservation();
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($reservationModel->updateStatus($id, $status)) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('success', 'Statut reservation mis a jour.');
        } else {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Impossible de mettre a jour le statut de la reservation.');
        }

 // IMPORTANT: redirection immediate pour terminer le flux courant.
        $this->redirect(route_url('admin'));
    }

    public function deleteReservation()
    {
 // IMPORTANT: bloque l acces si l utilisateur n est pas administrateur.
        $this->requireAdmin();

 // IMPORTANT: controle une condition critique de validation/securite.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('admin'));
        }

        $id = (int) ($_POST['id'] ?? 0);
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($id <= 0) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Reservation invalide.');
 // IMPORTANT: redirection immediate pour terminer le flux courant.
            $this->redirect(route_url('admin'));
        }

        $reservationModel = new Reservation();
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($reservationModel->delete($id)) {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('success', 'Reservation supprimee.');
        } else {
 // IMPORTANT: memorise un message utilisateur affiche a la prochaine page.
            $this->setFlash('error', 'Impossible de supprimer cette reservation.');
        }

 // IMPORTANT: redirection immediate pour terminer le flux courant.
        $this->redirect(route_url('admin'));
    }
}
