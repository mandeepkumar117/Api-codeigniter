<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use App\Models\EmployeeModel;

class ApiController extends ResourceController
{
    //post->Save Employee to table
   public function addEmployee(){
        $rules=array(
            "name" => "required",
            "email" => "required|valid_email|is_unique[employees.email]" 
        );  
        
        if(!$this->validate($rules)){
            $response=[
                "status" => false,
                "message" => $this->validator->getErrors(),
                "data" => []
            ];
        }
        else{
            $fileImage=$this->request->getFile("profile_image");
    
            if(!empty($fileImage)){
                // profile image available
                $imageName=$fileImage->getName();
                // abc.png, abc.png ->["abc", "png"]
                $temp=explode(".",$imageName);
    
                $newImqageName=round(microtime(true)).".".end($temp);
    
                if($fileImage->move("images",$newImqageName)){
                    // Success block - image uploaded
                    $data=[
                        "name" =>$this->request->getVar("name"),
                        "email" =>$this->request->getVar("email"),
                        "profile_image" => "/images/". $newImqageName
                    ];
                    $employeeObject= new EmployeeModel();
                    if($employeeObject->insert($data)){
                        // Success block
                        $response=[
                            "status" => true,
                            "message" => "Employee created successfully",
                            "data" =>[]
                        ];
                    }
                    else{
                        // Failed block
                        $response=[
                            "status"=>false,
                            "message" =>"Failed to create an employee",
                            "data"=>[]
                        ];
                    }
                }
                else{
                    // Failed to upload image
                    $response=[
                        "status"=>false,
                        "message" =>"Failed to upload image",
                        "data"=>[]
                    ];
                }
            }
            else{
                // No profile iamge available
                $data=[
                    "name"=>$this->request->getVar("name"),
                    "email"=>$this->request->getVar("email"),
                ];
                $employeeObject=new EmployeeModel();
                if($employeeObject->insert($data)){
                    // success
                    $response=[
                        "status"=>true,
                        "message"=>"Employees created succesfully",
                        "data"=>[]
                    ];
                }
                else{
                    // Error
                    $response=[
                        "status"=>false,
                        "message"=>"Failed to create an Empllyees",
                        "data"=>[]
                    ];
                }
            }
        }
        return $this->respondCreated($response);
    }
//    Get->List all Employee of table
   public function listEmployee(){
        $employeeObject=new EmployeeModel();
        $employees=$employeeObject->findAll();
        if(!empty($employees)){
           $response=[
                "status"=>true,
                "message"=>"Employees found",
                "data"=>$employees
            ]; 
        }
        else{
            // No Employees found in table
            $response=[
                "status"=>false,
                "message"=>"No Employees found",
                "data"=>[]
            ];
        }
        return $this->respondCreated($response);    
    }
   //Get ->Return Single employee information data
   public function getSingleEmployee($employeeId){
        $employeeObject=new EmployeeModel();
        $data=$employeeObject->find($employeeId);
        
        if(!empty($data)){
            // Employee exist
            $response=[
                "status"=>true,
                "message"=>"Employee fount in table",
                "data"=>$data
            ];
        }
        else{
            // Employee not exist
            $response=[
                "status"=>false,
                "message"=>"Employee not fount in table",
                "data"=>[]
            ];
        }
        return $this->respondCreated($response);
    }
   //(POSt - PUT) ->Update existing data of an employee
   public function updateEmployee($employeeId){
        $employeeObject=new EmployeeModel();
        $data=$employeeObject->find($employeeId);
        
        if(!empty($data)){
            // Exists
            $rules=[
                "name"=>"required",
                "email"=>"required|valid_email"
            ];
    
            if(!$this->validate($rules)){
                // Error
                $response=[
                "status"=>false,
                "message"=>$this->validator->getErrors(),
                "data"=>[]
            ];
            }
            else{
                // No Error
                $fileImage=$this->request->getFile("profile_image");
    
                if(!empty($fileImage)){
                    // profile image uploaded
                    $fileName=$fileImage->getName();
    
                    $temp=explode(".",$fileName);
                    $newImqageName=round(microtime(true)) . "." . end($temp);
                    // randomcharacters.png
                    if($fileImage->move("images".$newImqageName)){
                        $updatedData=[
                            "name"=>$this->request->getVar("name"),
                            "email"=>$this->request->getVar("email"),
                            "profile_image"=>"/images/" . $newImqageName
                        ];
                        if($employeeId->update($employeeId, $updatedData)){
                            //success block 
                            $response=[
                                "status"=>true,
                                "message"=>"Employee data successfully updated ",
                                "data"=>[]
                            ];
                        }
                        else{
                            // Error block
                            $response=[
                                "status"=>false,
                                "message"=>"Failed to update an employee",
                                "data"=>[]
                            ];
                        }
                    }
                    else{
                        // No image upload
                        $response=[
                            "status"=>false,
                            "message"=>"Failed to upload image",
                            "data"=>[]
                        ];
                    }
                }
                else{
                    // No image
                    $updatedData=[
                        "name"=>$this->request->getVar("name"),                    
                        "email"=>$this->request->getVar("email"),                    
                    ];
                    if($employeeObject->update($employeeId, $updatedData)){
                        // succes block
                        $response=[
                            "status"=>true,
                            "message"=>"Employee data successfully updated ",
                            "data"=>[]
                        ];
                    }
                    else{
                        // Error block
                        $response=[
                            "status"=>false,
                            "message"=>"Failed to update an employee",
                            "data"=>[]
                        ];
                    }
                }
            }
        }
        else{
            // Not found in table
            $response=[
                "status"=>false,
                "message"=>"Employee not found in table",
                "data"=>[]
            ];
        }
        return $this->respondCreated($response);
   }
   //(POST-DELETE) -> to delete an employee
   public function deleteEmployee($employeeId){
        $employeeObject=new EmployeeModel();
        $empData= $employeeObject->find($employeeId);
        if(!empty($empData)){
            // Employee exists
            if($employeeObject->delete($employeeId)){
                // success block
                $response=[
                    "status"=>true,
                    "message"=>"Deleted Successfully",
                    "data"=>[]
                ];
            }
            else{
                // Error block
                $response=[
                    "status"=>false,
                    "message"=>"Failed to Delete",
                    "data"=>[]
                ];
            }
        }    
        else{
            // Employee does not Exists
            $response=[
                "status"=>false,
                "message"=>"Employee Not found",
                "data"=>[]
            ];
        }
        return $this->respondCreated($response);
    }
}
