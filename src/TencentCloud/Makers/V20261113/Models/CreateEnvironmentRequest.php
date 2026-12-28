<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateEnvironment request structure.
 *
 * @method string getZoneId() Obtain <p>Makers site ID</p>
 * @method void setZoneId(string $ZoneId) Set <p>Makers site ID</p>
 * @method string getProjectId() Obtain <p>Project ID</p>
 * @method void setProjectId(string $ProjectId) Set <p>Project ID</p>
 * @method string getName() Obtain <p>Environment name, 2–32 characters</p>
 * @method void setName(string $Name) Set <p>Environment name, 2–32 characters</p>
 * @method string getSlug() Obtain <p>Environment identifier, 2–32 characters. Only letters, digits, and hyphens are supported, and it must start and end with a letter or digit. It is unique within a project (case-insensitive). If not passed, it is automatically generated from Name.</p>
 * @method void setSlug(string $Slug) Set <p>Environment identifier, 2–32 characters. Only letters, digits, and hyphens are supported, and it must start and end with a letter or digit. It is unique within a project (case-insensitive). If not passed, it is automatically generated from Name.</p>
 * @method array getBranches() Obtain <p>List of associated Git branch rules. glob wildcards are supported, and each rule can contain up to 255 characters. Branch rules cannot overlap with those of other environments in the project. If not passed, it is empty by default.</p>
 * @method void setBranches(array $Branches) Set <p>List of associated Git branch rules. glob wildcards are supported, and each rule can contain up to 255 characters. Branch rules cannot overlap with those of other environments in the project. If not passed, it is empty by default.</p>
 * @method boolean getAutoDeploy() Obtain <p>Whether to automatically deploy when a push is made to the associated branch. Default value: false.</p>
 * @method void setAutoDeploy(boolean $AutoDeploy) Set <p>Whether to automatically deploy when a push is made to the associated branch. Default value: false.</p>
 * @method array getEnvVars() Obtain <p>Environment-specific environment variables. After creation, the scope is fixed to the current environment.</p>
 * @method void setEnvVars(array $EnvVars) Set <p>Environment-specific environment variables. After creation, the scope is fixed to the current environment.</p>
 */
class CreateEnvironmentRequest extends AbstractModel
{
    /**
     * @var string <p>Makers site ID</p>
     */
    public $ZoneId;

    /**
     * @var string <p>Project ID</p>
     */
    public $ProjectId;

    /**
     * @var string <p>Environment name, 2–32 characters</p>
     */
    public $Name;

    /**
     * @var string <p>Environment identifier, 2–32 characters. Only letters, digits, and hyphens are supported, and it must start and end with a letter or digit. It is unique within a project (case-insensitive). If not passed, it is automatically generated from Name.</p>
     */
    public $Slug;

    /**
     * @var array <p>List of associated Git branch rules. glob wildcards are supported, and each rule can contain up to 255 characters. Branch rules cannot overlap with those of other environments in the project. If not passed, it is empty by default.</p>
     */
    public $Branches;

    /**
     * @var boolean <p>Whether to automatically deploy when a push is made to the associated branch. Default value: false.</p>
     */
    public $AutoDeploy;

    /**
     * @var array <p>Environment-specific environment variables. After creation, the scope is fixed to the current environment.</p>
     */
    public $EnvVars;

    /**
     * @param string $ZoneId <p>Makers site ID</p>
     * @param string $ProjectId <p>Project ID</p>
     * @param string $Name <p>Environment name, 2–32 characters</p>
     * @param string $Slug <p>Environment identifier, 2–32 characters. Only letters, digits, and hyphens are supported, and it must start and end with a letter or digit. It is unique within a project (case-insensitive). If not passed, it is automatically generated from Name.</p>
     * @param array $Branches <p>List of associated Git branch rules. glob wildcards are supported, and each rule can contain up to 255 characters. Branch rules cannot overlap with those of other environments in the project. If not passed, it is empty by default.</p>
     * @param boolean $AutoDeploy <p>Whether to automatically deploy when a push is made to the associated branch. Default value: false.</p>
     * @param array $EnvVars <p>Environment-specific environment variables. After creation, the scope is fixed to the current environment.</p>
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Slug",$param) and $param["Slug"] !== null) {
            $this->Slug = $param["Slug"];
        }

        if (array_key_exists("Branches",$param) and $param["Branches"] !== null) {
            $this->Branches = $param["Branches"];
        }

        if (array_key_exists("AutoDeploy",$param) and $param["AutoDeploy"] !== null) {
            $this->AutoDeploy = $param["AutoDeploy"];
        }

        if (array_key_exists("EnvVars",$param) and $param["EnvVars"] !== null) {
            $this->EnvVars = [];
            foreach ($param["EnvVars"] as $key => $value){
                $obj = new EnvironmentVariableInput();
                $obj->deserialize($value);
                array_push($this->EnvVars, $obj);
            }
        }
    }
}
