<?php
/**
 * @author : Gaellan
 * @link : https://github.com/Gaellan
 */


class PostManager extends AbstractManager
{
 public function __construct() {
        parent::__construct();
    }


public function findLatest() : array {
$query = $this->db->prepare('SELECT * FROM posts ORDER BY created_at DESC LIMIT 4');
        $query->execute();
        $results = $query->fetchAll(PDO::FETCH_ASSOC);
        $posts = [];
        $userManager = new UserManager();
        $categoryManager = new CategoryManager();

        foreach($results as $result) {
            $user = $userManager->findOne($result["author"]);
        $post = new Post ($result["title"], $result["excerpt"],$result["content"],
        $user,$result["created_at"], $result["id"]);
        
        $post->setCategories($categoryManager->findByPost($result["id"]));
        $posts[] = $post; }
        
        return $posts;
        }


 public function findOne(int $id) : ?Post {
$query = $this->db->prepare('SELECT * FROM posts WHERE id = :id');
        $parameters = [
            'id' => $id
        ];
        $query->execute($parameters);
        $result = $query->fetch(PDO::FETCH_ASSOC);
        if(!$result) return null;
        $userManager = new UserManager();
        $categoryManager = new CategoryManager();
        
            $user = $userManager->findOne($result["author"]);
        $post = new Post ($result["title"], $result["excerpt"],
        $result["content"], $user, $result["created_at"], $result["id"]);
        $post->setCategories($categoryManager->findByPost($result["id"]));

        return $post;
}

public function findByCategory(int $categoryId) : array {
    $query = $this->db->prepare('SELECT posts.*
    FROM posts
    JOIN posts_categories ON posts.id = posts_categories.post_id
    WHERE posts_categories.category_id = :categoryId');
        $parameters = 
            ['categoryId' => $categoryId];
        
        $query->execute($parameters);
        $results = $query->fetchAll(PDO::FETCH_ASSOC);
        $posts = [];
        
        $userManager = new UserManager();
        $categoryManager = new CategoryManager();

        foreach($results as $result)
        {   
            $user = $userManager->findOne($result["author"]);
            $post = new Post ($result["title"], $result["excerpt"],
            $result["content"], $user, $result["created_at"], $result["id"]);
            $post->setCategories($categoryManager->findByPost($result["id"]));
            $posts [] = $post; 
        }

        return $posts;
    } 

}