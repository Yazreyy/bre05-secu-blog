<?php
/**
 * @author : Gaellan
 * @link : https://github.com/Gaellan
 */


class CommentManager extends AbstractManager
{
     public function __construct() {
        parent::__construct();
    }


public function findByPost(int $id) : array {
    $query = $this->db->prepare('SELECT * FROM comments WHERE post_id = :post_id');
        $parameters = 
            ['post_id' => $id];
        
        $query->execute($parameters);
        $results = $query->fetchAll(PDO::FETCH_ASSOC);
        $comment = [];
        
        $userManager = new UserManager();
        $postManager = new PostManager();
        $post = $postManager->findOne($id);
        
        foreach($results as $result)
        {   
            $user = $userManager->findOne($result["user_id"]);
            $comment[] = new Comment ($result["content"], $user,
            $post,$result["id"]);
        }

        return $comment;
    } 

    public function create(Comment $comment) {
        $query = $this->db->prepare('insert INTO comments (content, user_id, post_id)
        VALUES (:content, :user_id, :post_id)');
        $parameters = [
            'content' => $comment->getContent(),
            'user_id' => $comment->getUser()->getId(),
            'post_id' => $comment->getPost()->getId()
        ];
        $query->execute($parameters);
        
    }
}