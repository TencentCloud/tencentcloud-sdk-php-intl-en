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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Target in Kong Upstream
 *
 * @method string getHost() Obtain <p>Destination host address.</p>
 * @method void setHost(string $Host) Set <p>Destination host address.</p>
 * @method integer getPort() Obtain <p>Port.</p>
 * @method void setPort(integer $Port) Set <p>Port.</p>
 * @method integer getWeight() Obtain <p>Weight.</p>
 * @method void setWeight(integer $Weight) Set <p>Weight.</p>
 * @method string getCreatedTime() Obtain <p>Creation time.</p>
 * @method void setCreatedTime(string $CreatedTime) Set <p>Creation time.</p>
 * @method string getCvmInstanceId() Obtain <p>CVM instance ID.</p>
 * @method void setCvmInstanceId(string $CvmInstanceId) Set <p>CVM instance ID.</p>
 * @method string getCvmInstanceName() Obtain <p>CVM instance name.</p>
 * @method void setCvmInstanceName(string $CvmInstanceName) Set <p>CVM instance name.</p>
 * @method string getHealth() Obtain <p>Health status.</p>
 * @method void setHealth(string $Health) Set <p>Health status.</p>
 * @method string getId() Obtain <p>Target ID</p>
 * @method void setId(string $Id) Set <p>Target ID</p>
 * @method string getSource() Obtain <p>Source of the Target.</p>
 * @method void setSource(string $Source) Set <p>Source of the Target.</p>
 * @method array getTags() Obtain <p>target tag.</p>
 * @method void setTags(array $Tags) Set <p>target tag.</p>
 */
class KongTarget extends AbstractModel
{
    /**
     * @var string <p>Destination host address.</p>
     */
    public $Host;

    /**
     * @var integer <p>Port.</p>
     */
    public $Port;

    /**
     * @var integer <p>Weight.</p>
     */
    public $Weight;

    /**
     * @var string <p>Creation time.</p>
     */
    public $CreatedTime;

    /**
     * @var string <p>CVM instance ID.</p>
     */
    public $CvmInstanceId;

    /**
     * @var string <p>CVM instance name.</p>
     */
    public $CvmInstanceName;

    /**
     * @var string <p>Health status.</p>
     */
    public $Health;

    /**
     * @var string <p>Target ID</p>
     */
    public $Id;

    /**
     * @var string <p>Source of the Target.</p>
     */
    public $Source;

    /**
     * @var array <p>target tag.</p>
     */
    public $Tags;

    /**
     * @param string $Host <p>Destination host address.</p>
     * @param integer $Port <p>Port.</p>
     * @param integer $Weight <p>Weight.</p>
     * @param string $CreatedTime <p>Creation time.</p>
     * @param string $CvmInstanceId <p>CVM instance ID.</p>
     * @param string $CvmInstanceName <p>CVM instance name.</p>
     * @param string $Health <p>Health status.</p>
     * @param string $Id <p>Target ID</p>
     * @param string $Source <p>Source of the Target.</p>
     * @param array $Tags <p>target tag.</p>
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
        if (array_key_exists("Host",$param) and $param["Host"] !== null) {
            $this->Host = $param["Host"];
        }

        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }

        if (array_key_exists("Weight",$param) and $param["Weight"] !== null) {
            $this->Weight = $param["Weight"];
        }

        if (array_key_exists("CreatedTime",$param) and $param["CreatedTime"] !== null) {
            $this->CreatedTime = $param["CreatedTime"];
        }

        if (array_key_exists("CvmInstanceId",$param) and $param["CvmInstanceId"] !== null) {
            $this->CvmInstanceId = $param["CvmInstanceId"];
        }

        if (array_key_exists("CvmInstanceName",$param) and $param["CvmInstanceName"] !== null) {
            $this->CvmInstanceName = $param["CvmInstanceName"];
        }

        if (array_key_exists("Health",$param) and $param["Health"] !== null) {
            $this->Health = $param["Health"];
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = $param["Source"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = $param["Tags"];
        }
    }
}
