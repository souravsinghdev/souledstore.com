<?php 
class fruit 
{
	// properties
     public $name;
     public $color;

     //method
	function set_name($name)
	{
		$this->name = $name;
	}
	function get_name(){
		return $this->color;
	}
}
 
  $apple = new fruit();
  $banana = new fruit();

  $apple->set_name('apple');
  $apple->set_name('banana');
  
  echo $apple->get_name();
  echo "<br>";
  echo $banana->get_name();
 ?>


 <!-- -------- -->
 <?php  // class
 class calculation{

 	public $first;
 	public $second;
 	public $c;


// method
public function sum($first=0,$second=0){
	// c=first+second;

	$this->c=$this->first+$this->second;

return $this->c;
}

public function sub($first=0,$second=0){
	// c=first+second;

	$this->c=$this->first-$this->second;

return $this->c;
}



 }

$obi1= new calculation;
$obj1->sum(3,5); //object
$obj1->sub(4,3);
echo($obj1->sum);

$obj2=new calculaton;
$obj2->sum(98, 67);
$obj2->sub(78,65);

?>