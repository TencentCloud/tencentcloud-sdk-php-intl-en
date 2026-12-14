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
 * ModifyEnvironment request structure.
 *
 * @method string getZoneId() Obtain <p>Makers site ID</p>
 * @method void setZoneId(string $ZoneId) Set <p>Makers site ID</p>
 * @method string getProjectId() Obtain <p>Project ID</p>
 * @method void setProjectId(string $ProjectId) Set <p>Project ID</p>
 * @method string getSlug() Obtain <p>Identifier of the environment to modify (case-insensitive). Built-in environments: Production and Preview</p>
 * @method void setSlug(string $Slug) Set <p>Identifier of the environment to modify (case-insensitive). Built-in environments: Production and Preview</p>
 * @method string getName() Obtain <p>Environment name, 2 to 32 characters. Built-in environments cannot be modified</p>
 * @method void setName(string $Name) Set <p>Environment name, 2 to 32 characters. Built-in environments cannot be modified</p>
 * @method array getBranches() Obtain <p>List of associated Git branch rules. glob wildcards are supported, and each rule can contain up to 255 characters. Passing this parameter replaces the entire list, and the rules cannot overlap with those of other environments in the project</p>
 * @method void setBranches(array $Branches) Set <p>List of associated Git branch rules. glob wildcards are supported, and each rule can contain up to 255 characters. Passing this parameter replaces the entire list, and the rules cannot overlap with those of other environments in the project</p>
 * @method boolean getAutoDeploy() Obtain <p>Indicates whether to deploy automatically when associated branches are pushed. This parameter does not take effect for the Production environment</p>
 * @method void setAutoDeploy(boolean $AutoDeploy) Set <p>Indicates whether to deploy automatically when associated branches are pushed. This parameter does not take effect for the Production environment</p>
 * @method array getEnvVars() Obtain <p>Environment-specific environment variables. If this parameter is not passed, the variables remain unchanged. If it is passed (including an empty array), all variables are replaced: Variables not in the list are deleted, and new keys are added</p>
 * @method void setEnvVars(array $EnvVars) Set <p>Environment-specific environment variables. If this parameter is not passed, the variables remain unchanged. If it is passed (including an empty array), all variables are replaced: Variables not in the list are deleted, and new keys are added</p>
 */
class ModifyEnvironmentRequest extends AbstractModel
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
     * @var string <p>Identifier of the environment to modify (case-insensitive). Built-in environments: Production and Preview</p>
     */
    public $Slug;

    /**
     * @var string <p>Environment name, 2 to 32 characters. Built-in environments cannot be modified</p>
     */
    public $Name;

    /**
     * @var array <p>List of associated Git branch rules. glob wildcards are supported, and each rule can contain up to 255 characters. Passing this parameter replaces the entire list, and the rules cannot overlap with those of other environments in the project</p>
     */
    public $Branches;

    /**
     * @var boolean <p>Indicates whether to deploy automatically when associated branches are pushed. This parameter does not take effect for the Production environment</p>
     */
    public $AutoDeploy;

    /**
     * @var array <p>Environment-specific environment variables. If this parameter is not passed, the variables remain unchanged. If it is passed (including an empty array), all variables are replaced: Variables not in the list are deleted, and new keys are added</p>
     */
    public $EnvVars;

    /**
     * @param string $ZoneId <p>Makers site ID</p>
     * @param string $ProjectId <p>Project ID</p>
     * @param string $Slug <p>Identifier of the environment to modify (case-insensitive). Built-in environments: Production and Preview</p>
     * @param string $Name <p>Environment name, 2 to 32 characters. Built-in environments cannot be modified</p>
     * @param array $Branches <p>List of associated Git branch rules. glob wildcards are supported, and each rule can contain up to 255 characters. Passing this parameter replaces the entire list, and the rules cannot overlap with those of other environments in the project</p>
     * @param boolean $AutoDeploy <p>Indicates whether to deploy automatically when associated branches are pushed. This parameter does not take effect for the Production environment</p>
     * @param array $EnvVars <p>Environment-specific environment variables. If this parameter is not passed, the variables remain unchanged. If it is passed (including an empty array), all variables are replaced: Variables not in the list are deleted, and new keys are added</p>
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

        if (array_key_exists("Slug",$param) and $param["Slug"] !== null) {
            $this->Slug = $param["Slug"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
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
