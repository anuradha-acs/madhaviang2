
<?php
class User {
    private $table = 'tblemployee';

    public function AuthenticateUser($email, $password) {
        global $mydb;
        
        $mydb->setQuery("SELECT * FROM {$this->table} WHERE USERNAME = '{$email}' AND USERPASS = '{$password}' AND ACCSTATUS = 'Active'");
        $user = $mydb->loadSingleResult();
        
        if ($user) {
            $_SESSION['EMPID'] = $user->EMPID;
            $_SESSION['EMPNAME'] = $user->FNAME . ' ' . $user->LNAME;
            $_SESSION['USERNAME'] = $user->USERNAME;
            $_SESSION['PASSWRD'] = $user->USERPASS;
            $_SESSION['ACCSTATUS'] = $user->ACCSTATUS;
            $_SESSION['EMPPOSITION'] = $user->POSITION;
            $_SESSION['EMPLOYID'] = $user->EMPLOYEEID;
            
            // Get company and department info
            $mydb->setQuery("SELECT c.COMPANY, d.DEPARTMENT 
                           FROM tblemployee e 
                           LEFT JOIN tbldepartment d ON e.DEPARTMENTID = d.DEPARTMENTID 
                           LEFT JOIN tblcompany c ON d.COMPID = c.COMPID 
                           WHERE e.EMPID = {$user->EMPID}");
            $details = $mydb->loadSingleResult();
            
            if ($details) {
                $_SESSION['COMPANY'] = $details->COMPANY;
                $_SESSION['DEPARTMENT'] = $details->DEPARTMENT;
            }
            
            return true;
        }
        return false;
    }
}
?>
