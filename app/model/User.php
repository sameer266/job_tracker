<?php 

class User extends  Model{

protected $table="users";





public function getUserByEmail($email){
    $stmt = $this->db->prepare(
        "SELECT * FROM {$this->table} WHERE email = ? LIMIT 1"
    );

    $stmt->bind_param("s",$email);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}


public function getUserByGoogleId($google_id){
    $stmt = $this->db->prepare(
        "SELECT * FROM {$this->table} WHERE google_id = ? LIMIT 1"
    );

    $stmt->bind_param("s",$google_id);
    $stmt->execute();

    $result = $stmt->get_result();

    return $result->fetch_assoc();
}

public function attachGoogleId($email,$google_id){
    $stmt = $this->db->prepare(
        "UPDATE {$this->table} SET google_id = ? WHERE email = ?"
    );

    $stmt->bind_param("ss",$google_id,$email);
    return $stmt->execute();
}   

public function createGoogleUser($name,$email,$google_id){
$stmt= $this->db->prepare(
    "INSERT INTO {$this->table} (name,email,google_id) VALUES (?,?,?) "
);
$stmt->bind_param('sss',$name,$email,$google_id);
return $stmt->execute();



}


public function checkLogin($email,$password){
    $stmt = $this->db->prepare(
        "SELECT * FROM {$this->table} WHERE email = ? LIMIT 1"
    );

    $stmt->bind_param("s",$email);
    $stmt->execute();



    $result = $stmt->get_result();

    if($user=$result->fetch_assoc()){
        if(password_verify($password,$user['password'])){

        return $user;
        }



    }

    return false;



}

public function createUser($name,$email,$password){

$hash=password_hash($password,PASSWORD_DEFAULT);
$stmt= $this->db->prepare(
    "INSERT INTO {$this->table} (name,email,password) VALUES (?,?,?) "
);

$stmt->bind_param('sss',$name,$email,$hash);
return $stmt->execute();
}

// Get user by ID
public function getUserById($id) {
    $stmt = $this->db->prepare(
        "SELECT * FROM {$this->table} WHERE id = ? LIMIT 1"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Update user profile (name and email)
public function updateProfile($id, $name, $email) {
    $stmt = $this->db->prepare(
        "UPDATE {$this->table} SET name = ?, email = ? WHERE id = ?"
    );
    $stmt->bind_param("ssi", $name, $email, $id);
    return $stmt->execute();
}

// Update password
public function updatePassword($id, $hashedPassword) {
    $stmt = $this->db->prepare(
        "UPDATE {$this->table} SET password = ? WHERE id = ?"
    );
    $stmt->bind_param("si", $hashedPassword, $id);
    return $stmt->execute();
}

// Delete user account
public function deleteUser($id) {
    $stmt = $this->db->prepare(
        "DELETE FROM {$this->table} WHERE id = ?"
    );
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

}

