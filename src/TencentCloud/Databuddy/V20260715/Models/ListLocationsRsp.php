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
 * Paginated query storage location list response
 *
 * @method array getLocations() Obtain List of storage location details
 * @method void setLocations(array $Locations) Set List of storage location details
 * @method integer getTotalCount() Obtain Total number of results
 * @method void setTotalCount(integer $TotalCount) Set Total number of results
 * @method string getSnapshotId() Obtain Snapshot ID
 * @method void setSnapshotId(string $SnapshotId) Set Snapshot ID
 * @method array getItems() Obtain Storage location + subscription flattened list (same order and length as Locations; Frontend prioritizes this field); Subscription status determination: FileEventSubscription not empty means enabled
 * @method void setItems(array $Items) Set Storage location + subscription flattened list (same order and length as Locations; Frontend prioritizes this field); Subscription status determination: FileEventSubscription not empty means enabled
 */
class ListLocationsRsp extends AbstractModel
{
    /**
     * @var array List of storage location details
     */
    public $Locations;

    /**
     * @var integer Total number of results
     */
    public $TotalCount;

    /**
     * @var string Snapshot ID
     */
    public $SnapshotId;

    /**
     * @var array Storage location + subscription flattened list (same order and length as Locations; Frontend prioritizes this field); Subscription status determination: FileEventSubscription not empty means enabled
     */
    public $Items;

    /**
     * @param array $Locations List of storage location details
     * @param integer $TotalCount Total number of results
     * @param string $SnapshotId Snapshot ID
     * @param array $Items Storage location + subscription flattened list (same order and length as Locations; Frontend prioritizes this field); Subscription status determination: FileEventSubscription not empty means enabled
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
        if (array_key_exists("Locations",$param) and $param["Locations"] !== null) {
            $this->Locations = [];
            foreach ($param["Locations"] as $key => $value){
                $obj = new LocationInfo();
                $obj->deserialize($value);
                array_push($this->Locations, $obj);
            }
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("SnapshotId",$param) and $param["SnapshotId"] !== null) {
            $this->SnapshotId = $param["SnapshotId"];
        }

        if (array_key_exists("Items",$param) and $param["Items"] !== null) {
            $this->Items = [];
            foreach ($param["Items"] as $key => $value){
                $obj = new ListLocationItem();
                $obj->deserialize($value);
                array_push($this->Items, $obj);
            }
        }
    }
}
