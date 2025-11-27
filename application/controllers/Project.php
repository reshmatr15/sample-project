<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Project extends CI_Controller{
	
	
	public function __construct(){
		parent::__construct();
		
		$this->load->model('Project_model');
		
	}
	public function index()
	{
		//$this->load->view('Project_view1');
		$this->load->view('login');
	}
	public function register(){

		$this->load->view('Project_view1');
	}
	
	public function add(){ 
		 $email=$this->input->post('email');
		$name=$this->input->post('name');
		$password=$this->input->post('password');
		$gender=$this->input->post('gender');

		$this->form_validation->set_rules('name','Enter name','required');
		$this->form_validation->set_rules('email','Email','required|valid_email');
		$this->form_validation->set_rules('password','password','required|min_length[6]');
		

		if ($this->form_validation->run() == FALSE) {
        $data['errors'] = validation_errors();
			
			$this->load->view('Project_view1', $data);
		}
		else{
					$fields= array(
						'email'=> $email,
						'name'=> $name,
						'password'=>$password,
						'gender'=>$gender
						);
						$db1=$this->Project_model->insert_array('tbl_register',$fields);
		
		
				if($db1){
					redirect('project/login');
				}
				else
				{
					
					$data['error']="problem to insert data";
					$this->load->view('Project_view1', $data);
				}

		}

	
	}
	
	public function view_table()
	{
		$data['table_array']=$this->Project_model->get_all();
		
		$this->load->view('Project_view2',$data);
		
	}
	
	public function update_list(){
		$id=$this->uri->segment(3);
		/*$c=array(
		'id'=>$id
		);*/
		$row['row']=$this->Project_model->get_row($id);
		$this->load->view('update_form',$row);
		
	}
	
	public function update(){
		$id=$this->input->post('id');
		$email=$this->input->post('email');
		$name=$this->input->post('name');
		$gender=$this->input->post('gender');
		$fields= array(
		'email'=> $email,
		'name'=> $name,
	
		'gender'=>$gender,
		'id'=>$id
		);
		$this->Project_model->update($id,$fields);
		redirect('project/view_table');
	}
	
	
	public function delete_list(){
		$id=$this->uri->segment(3);
		/*$c=array(
		'id'=>$id
		);*/
		$row['row']=$this->Project_model->delete_row($id);
		redirect('project/view_table');
	}


	public function login(){

		$this->load->view('login');
	}

	public function login_details(){

		$email=$this->input->post('email');
		$password=$this->input->post('password');

		$this->form_validation->set_rules('email','Email','required|valid_email');
		$this->form_validation->set_rules('password','password','required|min_length[5]');


		if ($this->form_validation->run() == FALSE) {
        $data['errors'] = validation_errors();
			
			$this->load->view('login', $data);
		}
		else{
		$fields=array(
			'email'=>$email,
			'password'=>$password
		);
		//print_r($fields);

		$row=$this->Project_model->login($fields);
		//print_r($row);exit;
		if($row){
			
			?>
			<script>alert("you are logged in successfully");</script>
				
			<?php 
				$this->load->view('dash');
		}
		else{
			$data['error']="invalid login credentials";
			$this->load->view('login',$data);
			
		}
		}
	}

	public function dashboard(){

		$this->load->view('dash');
	}
	
}
	