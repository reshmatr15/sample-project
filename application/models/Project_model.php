<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Project_model extends CI_Model{
	
	public function __construct(){
		parent::__construct();
		 $this->table="tbl_register";
	}
	
	
	
	 function insert_array( $table, $fields){
		
      $this->db->insert($table, $fields );
       $lastID = $this->db->insert_id();
       return $lastID;

    }
	
	function get_all($condition=array())
	{
      $this->db->where($condition );
        $this->db->from($this->table);
       
        $query = $this->db->get();
   
        return  $query->result();


    }
	
	function get_row($id){
      $this->db->where('id', $id);
      $this->db->from($this->table);
      $query = $this->db->get();
      $row = $query->row(); 
      return $row;

    }
	function update($id,$fields){
		
		
      $this->db->where('id',$id);
      $this->db->update($this->table, $fields);

    }
	
	function delete_row($id)
	{
		$this->db->where('id',$id);
		$this->db->delete($this->table);
	}

  function login($c)
  {
    $this->db->where($c);
    $this->db->from($this->table);
    $query=$this->db->get();
    $row=$query->row();
    
    
    return $row;
  }
		
	}

	

	