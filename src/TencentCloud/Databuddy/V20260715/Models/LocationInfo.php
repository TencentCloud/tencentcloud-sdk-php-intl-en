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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Storage location details.
 *
 * @method string getLocationName() Obtain Storage location name.
 * @method void setLocationName(string $LocationName) Set Storage location name.
 * @method string getLocationUri() Obtain Storage location URI.
 * @method void setLocationUri(string $LocationUri) Set Storage location URI.
 * @method string getComment() Obtain Storage location description.
 * @method void setComment(string $Comment) Set Storage location description.
 * @method array getProperties() Obtain Storage location attributes.
 * @method void setProperties(array $Properties) Set Storage location attributes.
 * @method Audit getAudit() Obtain Audit information.
 * @method void setAudit(Audit $Audit) Set Audit information.
 */
class LocationInfo extends AbstractModel
{
    /**
     * @var string Storage location name.
     */
    public $LocationName;

    /**
     * @var string Storage location URI.
     */
    public $LocationUri;

    /**
     * @var string Storage location description.
     */
    public $Comment;

    /**
     * @var array Storage location attributes.
     */
    public $Properties;

    /**
     * @var Audit Audit information.
     */
    public $Audit;

    /**
     * @param string $LocationName Storage location name.
     * @param string $LocationUri Storage location URI.
     * @param string $Comment Storage location description.
     * @param array $Properties Storage location attributes.
     * @param Audit $Audit Audit information.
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
        if (array_key_exists("LocationName",$param) and $param["LocationName"] !== null) {
            $this->LocationName = $param["LocationName"];
        }

        if (array_key_exists("LocationUri",$param) and $param["LocationUri"] !== null) {
            $this->LocationUri = $param["LocationUri"];
        }

        if (array_key_exists("Comment",$param) and $param["Comment"] !== null) {
            $this->Comment = $param["Comment"];
        }

        if (array_key_exists("Properties",$param) and $param["Properties"] !== null) {
            $this->Properties = [];
            foreach ($param["Properties"] as $key => $value){
                $obj = new KVPair();
                $obj->deserialize($value);
                array_push($this->Properties, $obj);
            }
        }

        if (array_key_exists("Audit",$param) and $param["Audit"] !== null) {
            $this->Audit = new Audit();
            $this->Audit->deserialize($param["Audit"]);
        }
    }
}
