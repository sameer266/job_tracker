<?php

class DeviceToken extends Model
{
    protected $table = 'device_tokens';

    /**
     * Insert or update token
     */
    public function saveOrUpdate($userId, $token)
    {
        $sql = "
            INSERT INTO {$this->table} (user_id, token)
            VALUES (?, ?)
            ON DUPLICATE KEY UPDATE
                user_id = VALUES(user_id)
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("is", $userId, $token);

        return $stmt->execute();
    }




    // /**
    //  * Get all tokens
    //  */
    // public function all()
    // {
    //     $query = "SELECT token FROM {$this->table}";
    //     $result = $this->db->query($query);

    //     return $result
    //         ? $result->fetch_all(MYSQLI_ASSOC)
    //         : [];
    // }

    // /**
    //  * Get tokens by user
    //  */
    // public function getByUser($userId)
    // {
    //     $stmt = $this->db->prepare(
    //         "SELECT token FROM {$this->table} WHERE user_id = ?"
    //     );
    //     $stmt->bind_param("i", $userId);
    //     $stmt->execute();

    //     return $stmt
    //         ->get_result()
    //         ->fetch_all(MYSQLI_ASSOC);
    // }

    // /**
    //  * Delete invalid token
    //  */
    // public function deleteToken($token)
    // {
    //     $stmt = $this->db->prepare(
    //         "DELETE FROM {$this->table} WHERE token = ?"
    //     );
    //     $stmt->bind_param("s", $token);

    //     return $stmt->execute();
    // }

    // public function getTokensByUser($userId)
    // {
    //     $stmt = $this->db->prepare(
    //         "SELECT token FROM {$this->table} WHERE user_id = ?"
    //     );
    //     $stmt->bind_param("i", $userId);
    //     $stmt->execute();

    //     return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    // }
}
