<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Play extends MY_Controller {

	const MAX_IMAGE_SIZE = 4194304; // 4 MiB
	const MAX_JSON_SIZE = 4194304; // 4 MiB
	const MAX_IMAGE_DIMENSION = 1000;

	public function __construct() {
		parent::__construct();
		$this->load->model(array('picture_model', 'drawing_model'));
	}

	public function index($mode = NORMAL_MODE) {
		unset($_SESSION['picture_id']);
		if (!in_array($mode, ALL_MODES)) $mode = NORMAL_MODE;
		if($mode == INFINITY_MODE){
			$output['models'] = $this->picture_model->get_dropdown();
			$output['default_pic_id'] = $this->config->item('default_pic_id');
		}
		$output['mode'] = $mode;
		$output['title'] = $this->drawing_model->get_mode_name($mode);
		if($mode == NORMAL_MODE) {
			$output['title'] = $this->lang->line('home').' | '.$output['title'];
		}
		$this->display_view('play/index', $output);
	}

	public function draw($mode = NORMAL_MODE) {
		if(!empty($_POST['pseudo'])){
			$_SESSION['pseudo'] = htmlspecialchars($_POST['pseudo']);
			
			$output['title'] = $this->lang->line('draw');
			$output['mode'] = $mode;
			if($mode == INFINITY_MODE){
				$output['picture'] = $this->picture_model->get((int)$this->input->post('model'));
			} else if(isset($_SESSION['picture_id'])) {
				$output['picture'] = $this->picture_model->get($_SESSION['picture_id']);
			} else {
				$output['picture'] = $this->db->query('SELECT * FROM pictures ORDER BY RAND() LIMIT 1')->result_object()[0];
			}
			if(empty($output['picture'])){ redirect('misc/error/404'); return; }
			$output['id'] = $output['picture']->id;
			$_SESSION['picture_id'] = $output['id'];

			if($mode == CHAIN_MODE){
				$drawing_real = $this->db->query('SELECT * FROM drawings WHERE fk_picture = ? AND type = 2 AND deleted = 0 ORDER BY id DESC', array((int)$output['picture']->id));
				if($drawing_real->num_rows() > 0){
					$output['picture'] = $drawing_real->result_object()[0];
				} else {
					$output['picture'] = $this->picture_model->get($_SESSION['picture_id']);
				}
			}

			switch ($mode) {
				case NORMAL_MODE:
				case CHAIN_MODE:
					$output['time'] = 45;
					break;
				case ROTATION_MODE:
					$output['time'] = 30;
					break;
				case PIXEL_ART_MODE:
					$output['time'] = 60;
					break;
				case BLINDED_MODE:
					$output['time'] = 2;
					break;
				case INFINITY_MODE:
					$output['time'] = '&infin;';
					break;
				default:
					$output['time'] = 45;
					break;
			}
			$this->display_view('play/draw', $output, false);
		} else {
			redirect('play/index/'.$mode);
		}
	}

	public function post($mode, $picture){
		unset($_SESSION['picture_id']);

		// Validate everything before anything is written to disk
		$mode = (int)$mode;
		$picture = (int)$picture;
		if(!in_array($mode, ALL_MODES, TRUE) || is_null($this->picture_model->get($picture)) || empty($_SESSION['pseudo'])){
			redirect('play/index');
			return;
		}

		$image = $this->input->post('image');
		$json = $this->input->post('json');
		if(!is_string($image) || !is_string($json)
			|| strlen($json) > self::MAX_JSON_SIZE
			|| strpos($image, 'data:image/png;base64,') !== 0){
			redirect('play/index/'.$mode);
			return;
		}
		$image = base64_decode(substr($image, strlen('data:image/png;base64,')), TRUE);
		$image_info = $image === FALSE ? FALSE : @getimagesizefromstring($image);
		if($image_info === FALSE
			|| strlen($image) > self::MAX_IMAGE_SIZE
			|| $image_info[2] !== IMAGETYPE_PNG
			|| $image_info[0] > self::MAX_IMAGE_DIMENSION
			|| $image_info[1] > self::MAX_IMAGE_DIMENSION
			|| !is_array(json_decode($json, TRUE))){
			redirect('play/index/'.$mode);
			return;
		}

		$dir = FCPATH."medias/drawings/".date("Y-m");
		if(!is_dir($dir)){
			mkdir($dir);
		}

		$picture_name = $picture."_".date("Ymd-His");
		$temp_name = $picture_name.'.png';
		$i = 0;
		while(is_file($dir.'/'.$temp_name)){
			$i++;
			$temp_name = $picture_name.'('.$i.').png';
		}
		
		file_put_contents($dir.'/'.$temp_name, $image);


		$dir = FCPATH."medias/json/".date("Y-m");
		if(!is_dir($dir)){
			mkdir($dir);
		}

		$json_filename = $picture."_".date("Ymd-His");
		$json_temp_name = $json_filename.'.json';
		$i = 0;
		while(is_file($dir.'/'.$json_temp_name)){
			$i++;
			$json_temp_name = $json_filename.'('.$i.').json';
		}
		
		file_put_contents($dir.'/'.$json_temp_name, $json);

		$this->load->library('user_agent');
		$pseudo = $_SESSION['pseudo'];
		if($this->agent->is_mobile()){
			$pseudo = '<i>' . $pseudo . '</i>';
		}

		$req = array(
			'pseudo' => $pseudo,
			'fk_picture' => $picture,
			'type' => $mode,
			'file' => date("Y-m").'/'.$temp_name,
			'json' => date("Y-m").'/'.$json_temp_name,
			'ip' => $_SERVER['REMOTE_ADDR']
		);
		$this->drawing_model->insert($req);
		redirect('gallery/index/'.$mode.'/'.$picture);
	}
}
