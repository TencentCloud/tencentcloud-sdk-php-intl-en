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
namespace TencentCloud\Vod\V20240718\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Incremental migration back-to-origin HTTP Header information.
 *
 * @method string getHeaderFollowMode() Obtain Http Header passthrough mode. Valid values:
<li>FOLLOW_ALL: Pass through ALL header information.</li>
<li>FOLLOW_PART: Pass through partial header info;</li>
<li>IGNORE_PART: Ignore partial header information.</li> Parameter required.
 * @method void setHeaderFollowMode(string $HeaderFollowMode) Set Http Header passthrough mode. Valid values:
<li>FOLLOW_ALL: Pass through ALL header information.</li>
<li>FOLLOW_PART: Pass through partial header info;</li>
<li>IGNORE_PART: Ignore partial header information.</li> Parameter required.
 * @method array getFollowHttpHeaderKeySet() Obtain Header Key collection to be passed through. Padding is required only when HeaderFollowMode takes value `FOLLOW_PART`.
 * @method void setFollowHttpHeaderKeySet(array $FollowHttpHeaderKeySet) Set Header Key collection to be passed through. Padding is required only when HeaderFollowMode takes value `FOLLOW_PART`.
 * @method array getNewHttpHeaderSet() Obtain Add new collection of key-value pairs for Header.
 * @method void setNewHttpHeaderSet(array $NewHttpHeaderSet) Set Add new collection of key-value pairs for Header.
 */
class IncrementalMigrationHttpHeaderInfo extends AbstractModel
{
    /**
     * @var string Http Header passthrough mode. Valid values:
<li>FOLLOW_ALL: Pass through ALL header information.</li>
<li>FOLLOW_PART: Pass through partial header info;</li>
<li>IGNORE_PART: Ignore partial header information.</li> Parameter required.
     */
    public $HeaderFollowMode;

    /**
     * @var array Header Key collection to be passed through. Padding is required only when HeaderFollowMode takes value `FOLLOW_PART`.
     */
    public $FollowHttpHeaderKeySet;

    /**
     * @var array Add new collection of key-value pairs for Header.
     */
    public $NewHttpHeaderSet;

    /**
     * @param string $HeaderFollowMode Http Header passthrough mode. Valid values:
<li>FOLLOW_ALL: Pass through ALL header information.</li>
<li>FOLLOW_PART: Pass through partial header info;</li>
<li>IGNORE_PART: Ignore partial header information.</li> Parameter required.
     * @param array $FollowHttpHeaderKeySet Header Key collection to be passed through. Padding is required only when HeaderFollowMode takes value `FOLLOW_PART`.
     * @param array $NewHttpHeaderSet Add new collection of key-value pairs for Header.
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
        if (array_key_exists("HeaderFollowMode",$param) and $param["HeaderFollowMode"] !== null) {
            $this->HeaderFollowMode = $param["HeaderFollowMode"];
        }

        if (array_key_exists("FollowHttpHeaderKeySet",$param) and $param["FollowHttpHeaderKeySet"] !== null) {
            $this->FollowHttpHeaderKeySet = $param["FollowHttpHeaderKeySet"];
        }

        if (array_key_exists("NewHttpHeaderSet",$param) and $param["NewHttpHeaderSet"] !== null) {
            $this->NewHttpHeaderSet = [];
            foreach ($param["NewHttpHeaderSet"] as $key => $value){
                $obj = new IncrementalMigrationHttpHeader();
                $obj->deserialize($value);
                array_push($this->NewHttpHeaderSet, $obj);
            }
        }
    }
}
