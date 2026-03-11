<?php
/**
 * @author : Gaellan
 * @link : https://github.com/Gaellan
 */


class UserManager extends AbstractManager
{

public function __construct() {
        parent::__construct();
    }

public function findByEmail(string $email) : ?User {
    $query = $this->db->prepare('SELECT * FROM users WHERE email = :email');
        $parameters = 
            ['email' => $email];
        
        $query->execute($parameters);
        $result = $query->fetch(PDO::FETCH_ASSOC);
        
        if(!$result) return null;
        
        return new User($result["username"], $result["email"], $result["password"], $result["role"],
        $result["created_at"],$result["id"]);

    } 

    public function findOne(int $id) : ?User {
    $query = $this->db->prepare('SELECT * FROM users WHERE id = :id');
        $parameters = [
            'id' => $id
        ];
        $query->execute($parameters);
        $result = $query->fetch(PDO::FETCH_ASSOC);

        if(!$result) return null;

        return new User ($result["username"], $result["email"],
        $result["password"], $result["role"], $result["created_at"], $result["id"]);
}

     public function create(User $user) : void {
        $query = $this->db->prepare('insert INTO users (username, email, password, role, created_at)
        VALUES (:username, :email, :password, :role, :created_at)');
        $parameters = [
            'username' => $user->getUsername(),
            'email' => $user->getEmail(),
            'password' => $user->getPassword(),
            'role' => $user->getRole(),
            'created_at' => $user->getCreated_at()
        ];
        $query->execute($parameters);
        $user->setId((int)$this->db->lastInsertId());
        
    }
}