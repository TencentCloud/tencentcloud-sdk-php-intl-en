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
namespace TencentCloud\Tokenhub\V20260322\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DeleteGlossaryEntries request structure.
 *
 * @method string getGlossaryId() Obtain Termbase ID. You can obtain it through the DescribeGlossaries API.
 * @method void setGlossaryId(string $GlossaryId) Set Termbase ID. You can obtain it through the DescribeGlossaries API.
 * @method array getEntries() Obtain Terminology entry list to be deleted. Up to 200 at a time.
 * @method void setEntries(array $Entries) Set Terminology entry list to be deleted. Up to 200 at a time.
 */
class DeleteGlossaryEntriesRequest extends AbstractModel
{
    /**
     * @var string Termbase ID. You can obtain it through the DescribeGlossaries API.
     */
    public $GlossaryId;

    /**
     * @var array Terminology entry list to be deleted. Up to 200 at a time.
     */
    public $Entries;

    /**
     * @param string $GlossaryId Termbase ID. You can obtain it through the DescribeGlossaries API.
     * @param array $Entries Terminology entry list to be deleted. Up to 200 at a time.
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
        if (array_key_exists("GlossaryId",$param) and $param["GlossaryId"] !== null) {
            $this->GlossaryId = $param["GlossaryId"];
        }

        if (array_key_exists("Entries",$param) and $param["Entries"] !== null) {
            $this->Entries = [];
            foreach ($param["Entries"] as $key => $value){
                $obj = new DeleteGlossaryEntryInput();
                $obj->deserialize($value);
                array_push($this->Entries, $obj);
            }
        }
    }
}
