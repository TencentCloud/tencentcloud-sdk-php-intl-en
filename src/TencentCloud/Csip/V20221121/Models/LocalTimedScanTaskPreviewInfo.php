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
 * Preview image information for local image scheduled tasks.
 *
 * @method integer getId() Obtain <p>Preview data id.</p>
 * @method void setId(integer $Id) Set <p>Preview data id.</p>
 * @method string getImageId() Obtain <p>Image ID.</p>
 * @method void setImageId(string $ImageId) Set <p>Image ID.</p>
 * @method string getImageName() Obtain <p>Image name.</p>
 * @method void setImageName(string $ImageName) Set <p>Image name.</p>
 * @method string getOwnerAccountName() Obtain <p>Account name to which the scheduled task belongs.</p>
 * @method void setOwnerAccountName(string $OwnerAccountName) Set <p>Account name to which the scheduled task belongs.</p>
 * @method string getOwnerUin() Obtain <p>uin of the account to which the scheduled task belongs.</p>
 * @method void setOwnerUin(string $OwnerUin) Set <p>uin of the account to which the scheduled task belongs.</p>
 * @method integer getOwnerAppId() Obtain <p>appid of the account to which the scheduled task belongs.</p>
 * @method void setOwnerAppId(integer $OwnerAppId) Set <p>appid of the account to which the scheduled task belongs.</p>
 * @method boolean getIsLatestImage() Obtain <p>Whether it is the latest image.</p>
 * @method void setIsLatestImage(boolean $IsLatestImage) Set <p>Whether it is the latest image.</p>
 * @method string getImageRepoAddress() Obtain <p>Image URL.</p>
 * @method void setImageRepoAddress(string $ImageRepoAddress) Set <p>Image URL.</p>
 * @method string getImageTag() Obtain <p>Image tag.</p>
 * @method void setImageTag(string $ImageTag) Set <p>Image tag.</p>
 */
class LocalTimedScanTaskPreviewInfo extends AbstractModel
{
    /**
     * @var integer <p>Preview data id.</p>
     */
    public $Id;

    /**
     * @var string <p>Image ID.</p>
     */
    public $ImageId;

    /**
     * @var string <p>Image name.</p>
     */
    public $ImageName;

    /**
     * @var string <p>Account name to which the scheduled task belongs.</p>
     */
    public $OwnerAccountName;

    /**
     * @var string <p>uin of the account to which the scheduled task belongs.</p>
     */
    public $OwnerUin;

    /**
     * @var integer <p>appid of the account to which the scheduled task belongs.</p>
     */
    public $OwnerAppId;

    /**
     * @var boolean <p>Whether it is the latest image.</p>
     */
    public $IsLatestImage;

    /**
     * @var string <p>Image URL.</p>
     */
    public $ImageRepoAddress;

    /**
     * @var string <p>Image tag.</p>
     */
    public $ImageTag;

    /**
     * @param integer $Id <p>Preview data id.</p>
     * @param string $ImageId <p>Image ID.</p>
     * @param string $ImageName <p>Image name.</p>
     * @param string $OwnerAccountName <p>Account name to which the scheduled task belongs.</p>
     * @param string $OwnerUin <p>uin of the account to which the scheduled task belongs.</p>
     * @param integer $OwnerAppId <p>appid of the account to which the scheduled task belongs.</p>
     * @param boolean $IsLatestImage <p>Whether it is the latest image.</p>
     * @param string $ImageRepoAddress <p>Image URL.</p>
     * @param string $ImageTag <p>Image tag.</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("ImageId",$param) and $param["ImageId"] !== null) {
            $this->ImageId = $param["ImageId"];
        }

        if (array_key_exists("ImageName",$param) and $param["ImageName"] !== null) {
            $this->ImageName = $param["ImageName"];
        }

        if (array_key_exists("OwnerAccountName",$param) and $param["OwnerAccountName"] !== null) {
            $this->OwnerAccountName = $param["OwnerAccountName"];
        }

        if (array_key_exists("OwnerUin",$param) and $param["OwnerUin"] !== null) {
            $this->OwnerUin = $param["OwnerUin"];
        }

        if (array_key_exists("OwnerAppId",$param) and $param["OwnerAppId"] !== null) {
            $this->OwnerAppId = $param["OwnerAppId"];
        }

        if (array_key_exists("IsLatestImage",$param) and $param["IsLatestImage"] !== null) {
            $this->IsLatestImage = $param["IsLatestImage"];
        }

        if (array_key_exists("ImageRepoAddress",$param) and $param["ImageRepoAddress"] !== null) {
            $this->ImageRepoAddress = $param["ImageRepoAddress"];
        }

        if (array_key_exists("ImageTag",$param) and $param["ImageTag"] !== null) {
            $this->ImageTag = $param["ImageTag"];
        }
    }
}
