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
 * Local image list item
 *
 * @method integer getAppID() Obtain <p>Associated account appid.</p>
 * @method void setAppID(integer $AppID) Set <p>Associated account appid.</p>
 * @method string getImageId() Obtain <p>Image ID.</p>
 * @method void setImageId(string $ImageId) Set <p>Image ID.</p>
 * @method string getImageName() Obtain <p>Image name.</p>
 * @method void setImageName(string $ImageName) Set <p>Image name.</p>
 * @method string getImageVersion() Obtain <p>Mirror version (tag), parsed from image_name by : and taking the last segment.</p>
 * @method void setImageVersion(string $ImageVersion) Set <p>Mirror version (tag), parsed from image_name by : and taking the last segment.</p>
 * @method integer getContainerCount() Obtain <p>Number of associated containers.</p>
 * @method void setContainerCount(integer $ContainerCount) Set <p>Number of associated containers.</p>
 * @method integer getHostCount() Obtain <p>Associated hosts.</p>
 * @method void setHostCount(integer $HostCount) Set <p>Associated hosts.</p>
 * @method string getUpdateTime() Obtain <p>Latest synchronization time</p>
 * @method void setUpdateTime(string $UpdateTime) Set <p>Latest synchronization time</p>
 * @method string getNickName() Obtain <p>Associated account nickname.</p>
 * @method void setNickName(string $NickName) Set <p>Associated account nickname.</p>
 * @method integer getImageSize() Obtain <p>Image size</p><p>Unit: byte</p>
 * @method void setImageSize(integer $ImageSize) Set <p>Image size</p><p>Unit: byte</p>
 */
class LocalImageListItem extends AbstractModel
{
    /**
     * @var integer <p>Associated account appid.</p>
     */
    public $AppID;

    /**
     * @var string <p>Image ID.</p>
     */
    public $ImageId;

    /**
     * @var string <p>Image name.</p>
     */
    public $ImageName;

    /**
     * @var string <p>Mirror version (tag), parsed from image_name by : and taking the last segment.</p>
     */
    public $ImageVersion;

    /**
     * @var integer <p>Number of associated containers.</p>
     */
    public $ContainerCount;

    /**
     * @var integer <p>Associated hosts.</p>
     */
    public $HostCount;

    /**
     * @var string <p>Latest synchronization time</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>Associated account nickname.</p>
     */
    public $NickName;

    /**
     * @var integer <p>Image size</p><p>Unit: byte</p>
     */
    public $ImageSize;

    /**
     * @param integer $AppID <p>Associated account appid.</p>
     * @param string $ImageId <p>Image ID.</p>
     * @param string $ImageName <p>Image name.</p>
     * @param string $ImageVersion <p>Mirror version (tag), parsed from image_name by : and taking the last segment.</p>
     * @param integer $ContainerCount <p>Number of associated containers.</p>
     * @param integer $HostCount <p>Associated hosts.</p>
     * @param string $UpdateTime <p>Latest synchronization time</p>
     * @param string $NickName <p>Associated account nickname.</p>
     * @param integer $ImageSize <p>Image size</p><p>Unit: byte</p>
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
        if (array_key_exists("AppID",$param) and $param["AppID"] !== null) {
            $this->AppID = $param["AppID"];
        }

        if (array_key_exists("ImageId",$param) and $param["ImageId"] !== null) {
            $this->ImageId = $param["ImageId"];
        }

        if (array_key_exists("ImageName",$param) and $param["ImageName"] !== null) {
            $this->ImageName = $param["ImageName"];
        }

        if (array_key_exists("ImageVersion",$param) and $param["ImageVersion"] !== null) {
            $this->ImageVersion = $param["ImageVersion"];
        }

        if (array_key_exists("ContainerCount",$param) and $param["ContainerCount"] !== null) {
            $this->ContainerCount = $param["ContainerCount"];
        }

        if (array_key_exists("HostCount",$param) and $param["HostCount"] !== null) {
            $this->HostCount = $param["HostCount"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("NickName",$param) and $param["NickName"] !== null) {
            $this->NickName = $param["NickName"];
        }

        if (array_key_exists("ImageSize",$param) and $param["ImageSize"] !== null) {
            $this->ImageSize = $param["ImageSize"];
        }
    }
}
