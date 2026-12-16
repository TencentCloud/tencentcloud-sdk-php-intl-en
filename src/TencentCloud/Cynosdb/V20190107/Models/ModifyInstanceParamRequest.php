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
namespace TencentCloud\Cynosdb\V20190107\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyInstanceParam request structure.
 *
 * @method string getClusterId() Obtain <p>Cluster ID.</p>
 * @method void setClusterId(string $ClusterId) Set <p>Cluster ID.</p>
 * @method array getInstanceIds() Obtain <p>Instance ID.</p>
 * @method void setInstanceIds(array $InstanceIds) Set <p>Instance ID.</p>
 * @method array getClusterParamList() Obtain <p>List of cluster parameters, for example, [{           &quot;CurrentValue&quot;:&quot;2&quot;,        &quot;ParamName&quot;:&quot;auto_increment_increment&quot;}].</p>
 * @method void setClusterParamList(array $ClusterParamList) Set <p>List of cluster parameters, for example, [{           &quot;CurrentValue&quot;:&quot;2&quot;,        &quot;ParamName&quot;:&quot;auto_increment_increment&quot;}].</p>
 * @method array getInstanceParamList() Obtain <p>List of instance parameters, for example, [{           &quot;CurrentValue&quot;:&quot;2&quot;,        &quot;ParamName&quot;:&quot;innodb_stats_transient_sample_pages&quot;}].</p>
 * @method void setInstanceParamList(array $InstanceParamList) Set <p>List of instance parameters, for example, [{           &quot;CurrentValue&quot;:&quot;2&quot;,        &quot;ParamName&quot;:&quot;innodb_stats_transient_sample_pages&quot;}].</p>
 * @method string getIsInMaintainPeriod() Obtain <p>yes: modify within the maintenance window. no: execute immediately (default value).</p>
 * @method void setIsInMaintainPeriod(string $IsInMaintainPeriod) Set <p>yes: modify within the maintenance window. no: execute immediately (default value).</p>
 */
class ModifyInstanceParamRequest extends AbstractModel
{
    /**
     * @var string <p>Cluster ID.</p>
     */
    public $ClusterId;

    /**
     * @var array <p>Instance ID.</p>
     */
    public $InstanceIds;

    /**
     * @var array <p>List of cluster parameters, for example, [{           &quot;CurrentValue&quot;:&quot;2&quot;,        &quot;ParamName&quot;:&quot;auto_increment_increment&quot;}].</p>
     */
    public $ClusterParamList;

    /**
     * @var array <p>List of instance parameters, for example, [{           &quot;CurrentValue&quot;:&quot;2&quot;,        &quot;ParamName&quot;:&quot;innodb_stats_transient_sample_pages&quot;}].</p>
     */
    public $InstanceParamList;

    /**
     * @var string <p>yes: modify within the maintenance window. no: execute immediately (default value).</p>
     */
    public $IsInMaintainPeriod;

    /**
     * @param string $ClusterId <p>Cluster ID.</p>
     * @param array $InstanceIds <p>Instance ID.</p>
     * @param array $ClusterParamList <p>List of cluster parameters, for example, [{           &quot;CurrentValue&quot;:&quot;2&quot;,        &quot;ParamName&quot;:&quot;auto_increment_increment&quot;}].</p>
     * @param array $InstanceParamList <p>List of instance parameters, for example, [{           &quot;CurrentValue&quot;:&quot;2&quot;,        &quot;ParamName&quot;:&quot;innodb_stats_transient_sample_pages&quot;}].</p>
     * @param string $IsInMaintainPeriod <p>yes: modify within the maintenance window. no: execute immediately (default value).</p>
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
        if (array_key_exists("ClusterId",$param) and $param["ClusterId"] !== null) {
            $this->ClusterId = $param["ClusterId"];
        }

        if (array_key_exists("InstanceIds",$param) and $param["InstanceIds"] !== null) {
            $this->InstanceIds = $param["InstanceIds"];
        }

        if (array_key_exists("ClusterParamList",$param) and $param["ClusterParamList"] !== null) {
            $this->ClusterParamList = [];
            foreach ($param["ClusterParamList"] as $key => $value){
                $obj = new ModifyParamItem();
                $obj->deserialize($value);
                array_push($this->ClusterParamList, $obj);
            }
        }

        if (array_key_exists("InstanceParamList",$param) and $param["InstanceParamList"] !== null) {
            $this->InstanceParamList = [];
            foreach ($param["InstanceParamList"] as $key => $value){
                $obj = new ModifyParamItem();
                $obj->deserialize($value);
                array_push($this->InstanceParamList, $obj);
            }
        }

        if (array_key_exists("IsInMaintainPeriod",$param) and $param["IsInMaintainPeriod"] !== null) {
            $this->IsInMaintainPeriod = $param["IsInMaintainPeriod"];
        }
    }
}
