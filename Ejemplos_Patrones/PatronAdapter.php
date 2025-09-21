<?php

interface IUserProvider{
    public function getDataUser();

}

class OldApis{
    public function fetchUserData() : array {
        $data = file_get_contents('data_old.json') ;
        $array_data = json_decode($data, true);
        return $array_data;       
    }
}

class UserAdapter implements IUserProvider{
    private OldApis $oldApi;

    public function __construct(OldApis $oldApi)
    {
        $this->oldApi = $oldApi;
    }
    public function getDataUser()
    {
       $oldUserData = $this->oldApi->fetchUserData();
       
       return [
        'name' => $oldUserData['first_name'] . ' ' . $oldUserData['last_name'],
        'contact' => $oldUserData['phone']
       ];
    }
}