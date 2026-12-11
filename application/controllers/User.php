<?php defined('BASEPATH') OR exit('No direct script access allowed');

class User extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model(array('user_model', 'drawing_model'));
	}

	const MAX_LOGIN_ATTEMPTS = 10;
	const LOGIN_LOCKOUT_SECONDS = 900; // 15 minutes

	public function login() {
		$output['title'] = $this->lang->line('login');

		if(isset($_POST['login'])){
			$this->load->driver('cache', array('adapter' => 'file', 'backup' => 'dummy'));
			$attempts_key = 'login_fail_'.md5($this->input->ip_address());
			$attempts = (int)$this->cache->get($attempts_key);

			if($attempts >= self::MAX_LOGIN_ATTEMPTS){
				$output['message'] = $this->lang->line('msg_too_many_attempts');
			} else if(empty($_POST['pseudo']) || empty($_POST['password'])){
				$output['message'] = $this->lang->line('msg_complete_all_fields');
			} else if(!$this->user_model->check_password($_POST['pseudo'], $_POST['password'])){
				$this->cache->save($attempts_key, $attempts + 1, self::LOGIN_LOCKOUT_SECONDS);
				$output['message'] = $this->lang->line('msg_auth_error');
			} else {
				$this->cache->delete($attempts_key);
				// New session id on privilege change (prevents session fixation)
				$this->session->sess_regenerate(TRUE);
				$user = $this->user_model->with('user_type')->get_by('pseudo', $_POST['pseudo']);
				$_SESSION['user_id']	= $user->id;
				$_SESSION['username']	= $user->pseudo;
				$_SESSION['user_access']= $user->user_type->level;
				$_SESSION['logged_in']	= true;

				redirect();
			}
		}
		$this->display_view('user/login', $output);
	}

	public function register() {
		redirect('misc/error/403');
		/*
		$output['title'] = $this->lang->line('register');

		if(isset($_POST['register'])){
			if(empty($_POST['pseudo']) || empty($_POST['password']) || empty($_POST['passconf'])){
				$output['message'] = $this->lang->line('msg_complete_all_fields');
			} else if(preg_match('/^[a-zA-Z0-9_-]+$/', $_POST['pseudo']) != 1){
				$output['message'] = $this->lang->line('msg_invalid_pseudo');
			} else if($this->user_model->count_by('pseudo="'.$_POST['pseudo'].'"') > 0){
				$output['message'] = $this->lang->line('msg_used_pseudo');
			} else if($_POST['password'] != $_POST['passconf']){
				$output['message'] = $this->lang->line('msg_passwords_mismatch');
			} else {
				$req = array(
					'pseudo' => $_POST['pseudo'],
					'email' => $_POST['email'],
					'password' => password_hash($_POST['password'], PASSWORD_DEFAULT)
				);
				$id = $this->user_model->insert($req);

				$_SESSION['user_id']	= $id;
				$_SESSION['username']	= $_POST['pseudo'];
				$_SESSION['user_access']= 2;
				$_SESSION['logged_in']	= true;

				redirect();
			}
		}

		$this->display_view('user/register', $output);
		*/
	}

	public function logout() {
		$this->require_post();
		session_destroy();
		redirect('user/login');
	}

	public function settings() {

		if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] == true){
			$output['title'] = $this->lang->line('settings');

			if(isset($_POST['submit'])){
				if(empty($_POST['old_password']) || empty($_POST['new_password']) || empty($_POST['passconf'])){
					$output['message'] = $this->lang->line('msg_complete_all_fields');
				} else if($_POST['new_password'] != $_POST['passconf']){
					$output['message'] = $this->lang->line('msg_passwords_mismatch');
				} else if(!$this->user_model->check_password($_SESSION['username'], $_POST['old_password'])){
					$output['message'] = $this->lang->line('msg_auth_error');
				} else {
					$output['success'] = true;
					$output['message'] = $this->lang->line('msg_password_success');
					$req = array('password' => password_hash($_POST['new_password'], PASSWORD_DEFAULT));
					$this->user_model->update($_SESSION['user_id'], $req);
				}
			}

			$this->display_view('user/settings', $output);
		} else {
			redirect('user/login');
		}
	}

}
