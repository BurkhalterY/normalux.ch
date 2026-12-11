<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Modo extends MY_Controller {

	protected $access_level = ACCESS_LVL_MODO;

	public function __construct() {
		parent::__construct();
		$this->load->model(array('drawing_model', 'comment_model'));
	}

	public function drawing($id, $deleted=TRUE) {
		$this->require_post();
		$req = array('deleted' => (bool)$deleted);
		$id = (int)$id;
		$this->drawing_model->update($id, $req);
		$this->redirect_back('gallery/details/'.$id);
	}

	public function comment($id, $deleted=TRUE) {
		$this->require_post();
		$req = array('deleted' => (bool)$deleted);
		$id = (int)$id;
		$this->comment_model->update($id, $req);
		$this->redirect_back('gallery');
	}

}
