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
 * ModifyExposureTag request structure.
 *
 * @method array getExposureIDs() Obtain <p>Set of cloud boundary analysis IDs.</p>
 * @method void setExposureIDs(array $ExposureIDs) Set <p>Set of cloud boundary analysis IDs.</p>
 * @method string getTag() Obtain <p>Tag.</p>
 * @method void setTag(string $Tag) Set <p>Tag.</p>
 * @method array getMemberId() Obtain <p>Group account member id</p>
 * @method void setMemberId(array $MemberId) Set <p>Group account member id</p>
 * @method string getComment() Obtain <p>Remarks.</p>
 * @method void setComment(string $Comment) Set <p>Remarks.</p>
 */
class ModifyExposureTagRequest extends AbstractModel
{
    /**
     * @var array <p>Set of cloud boundary analysis IDs.</p>
     */
    public $ExposureIDs;

    /**
     * @var string <p>Tag.</p>
     */
    public $Tag;

    /**
     * @var array <p>Group account member id</p>
     */
    public $MemberId;

    /**
     * @var string <p>Remarks.</p>
     */
    public $Comment;

    /**
     * @param array $ExposureIDs <p>Set of cloud boundary analysis IDs.</p>
     * @param string $Tag <p>Tag.</p>
     * @param array $MemberId <p>Group account member id</p>
     * @param string $Comment <p>Remarks.</p>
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
        if (array_key_exists("ExposureIDs",$param) and $param["ExposureIDs"] !== null) {
            $this->ExposureIDs = $param["ExposureIDs"];
        }

        if (array_key_exists("Tag",$param) and $param["Tag"] !== null) {
            $this->Tag = $param["Tag"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("Comment",$param) and $param["Comment"] !== null) {
            $this->Comment = $param["Comment"];
        }
    }
}
