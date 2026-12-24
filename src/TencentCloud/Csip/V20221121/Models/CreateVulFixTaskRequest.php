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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateVulFixTask request structure.
 *
 * @method array getFixItems() Obtain <p>List of fix items. Each item specifies a vulnerability or KB patch and the hosts to fix.<br>Input parameter limit: Up to 100 items, with a total of no more than 5,000 instances.</p>
 * @method void setFixItems(array $FixItems) Set <p>List of fix items. Each item specifies a vulnerability or KB patch and the hosts to fix.<br>Input parameter limit: Up to 100 items, with a total of no more than 5,000 instances.</p>
 * @method array getMemberId() Obtain <p>Member id of the organization account.</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the organization account.</p>
 * @method integer getTimeout() Obtain <p>Maximum fix time.<br>Unit: second.<br>Default value: 3600.</p>
 * @method void setTimeout(integer $Timeout) Set <p>Maximum fix time.<br>Unit: second.<br>Default value: 3600.</p>
 * @method boolean getCreateSnapshot() Obtain <p>Whether to create a disk snapshot before the fix.<br>Default value: false.</p>
 * @method void setCreateSnapshot(boolean $CreateSnapshot) Set <p>Whether to create a disk snapshot before the fix.<br>Default value: false.</p>
 * @method string getSnapshotName() Obtain <p>Snapshot name. This parameter is valid only when CreateSnapshot is true. Input parameter limit: Up to 60 characters. If the name exceeds this limit, it will be automatically truncated.</p>
 * @method void setSnapshotName(string $SnapshotName) Set <p>Snapshot name. This parameter is valid only when CreateSnapshot is true. Input parameter limit: Up to 60 characters. If the name exceeds this limit, it will be automatically truncated.</p>
 * @method integer getSaveDays() Obtain <p>Number of days to retain the snapshot. This parameter is valid only when CreateSnapshot is true.</p>
 * @method void setSaveDays(integer $SaveDays) Set <p>Number of days to retain the snapshot. This parameter is valid only when CreateSnapshot is true.</p>
 * @method array getSkipSnapshotInstanceIds() Obtain <p>ID of the instance for which no snapshot is created.</p>
 * @method void setSkipSnapshotInstanceIds(array $SkipSnapshotInstanceIds) Set <p>ID of the instance for which no snapshot is created.</p>
 */
class CreateVulFixTaskRequest extends AbstractModel
{
    /**
     * @var array <p>List of fix items. Each item specifies a vulnerability or KB patch and the hosts to fix.<br>Input parameter limit: Up to 100 items, with a total of no more than 5,000 instances.</p>
     */
    public $FixItems;

    /**
     * @var array <p>Member id of the organization account.</p>
     */
    public $MemberId;

    /**
     * @var integer <p>Maximum fix time.<br>Unit: second.<br>Default value: 3600.</p>
     */
    public $Timeout;

    /**
     * @var boolean <p>Whether to create a disk snapshot before the fix.<br>Default value: false.</p>
     */
    public $CreateSnapshot;

    /**
     * @var string <p>Snapshot name. This parameter is valid only when CreateSnapshot is true. Input parameter limit: Up to 60 characters. If the name exceeds this limit, it will be automatically truncated.</p>
     */
    public $SnapshotName;

    /**
     * @var integer <p>Number of days to retain the snapshot. This parameter is valid only when CreateSnapshot is true.</p>
     */
    public $SaveDays;

    /**
     * @var array <p>ID of the instance for which no snapshot is created.</p>
     */
    public $SkipSnapshotInstanceIds;

    /**
     * @param array $FixItems <p>List of fix items. Each item specifies a vulnerability or KB patch and the hosts to fix.<br>Input parameter limit: Up to 100 items, with a total of no more than 5,000 instances.</p>
     * @param array $MemberId <p>Member id of the organization account.</p>
     * @param integer $Timeout <p>Maximum fix time.<br>Unit: second.<br>Default value: 3600.</p>
     * @param boolean $CreateSnapshot <p>Whether to create a disk snapshot before the fix.<br>Default value: false.</p>
     * @param string $SnapshotName <p>Snapshot name. This parameter is valid only when CreateSnapshot is true. Input parameter limit: Up to 60 characters. If the name exceeds this limit, it will be automatically truncated.</p>
     * @param integer $SaveDays <p>Number of days to retain the snapshot. This parameter is valid only when CreateSnapshot is true.</p>
     * @param array $SkipSnapshotInstanceIds <p>ID of the instance for which no snapshot is created.</p>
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
        if (array_key_exists("FixItems",$param) and $param["FixItems"] !== null) {
            $this->FixItems = [];
            foreach ($param["FixItems"] as $key => $value){
                $obj = new VulFixItem();
                $obj->deserialize($value);
                array_push($this->FixItems, $obj);
            }
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("Timeout",$param) and $param["Timeout"] !== null) {
            $this->Timeout = $param["Timeout"];
        }

        if (array_key_exists("CreateSnapshot",$param) and $param["CreateSnapshot"] !== null) {
            $this->CreateSnapshot = $param["CreateSnapshot"];
        }

        if (array_key_exists("SnapshotName",$param) and $param["SnapshotName"] !== null) {
            $this->SnapshotName = $param["SnapshotName"];
        }

        if (array_key_exists("SaveDays",$param) and $param["SaveDays"] !== null) {
            $this->SaveDays = $param["SaveDays"];
        }

        if (array_key_exists("SkipSnapshotInstanceIds",$param) and $param["SkipSnapshotInstanceIds"] !== null) {
            $this->SkipSnapshotInstanceIds = $param["SkipSnapshotInstanceIds"];
        }
    }
}
