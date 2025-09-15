<?php
class Dboperation
{   
    public $con,$res;
    function __construct()
    {
        $this->con=mysqli_connect("localhost","root","","Ewaste");
        if(!$this->con)
        {
            die("Connection failed:".mysqli_connect_error());
        }
    }
    public function executequery($sql)
    {
        $this->res=mysqli_query($this->con,$sql);
        return $this->res;
    }
}
?>