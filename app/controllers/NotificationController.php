<?php
class NotificationController extends Controller {
    public function index() {
        $notifModel = $this->model('Notification');
        $notifs = $notifModel->getByUser($_SESSION['user_id']);
        $this->view('notifications/index', ['notifications' => $notifs]);
    }
}