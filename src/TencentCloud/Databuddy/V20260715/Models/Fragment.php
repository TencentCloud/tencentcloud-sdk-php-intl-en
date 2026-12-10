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
 * Code snippet.
 *
 * @method string getName() Obtain Field name.
 * @method void setName(string $Name) Set Field name.
 * @method string getType() Obtain Field type
 * @method void setType(string $Type) Set Field type
 * @method string getComment() Obtain Table field description.
 * @method void setComment(string $Comment) Set Table field description.
 * @method string getContent() Obtain Snippet content.
 * @method void setContent(string $Content) Set Snippet content.
 * @method string getLang() Obtain Snippet language.
 * @method void setLang(string $Lang) Set Snippet language.
 */
class Fragment extends AbstractModel
{
    /**
     * @var string Field name.
     */
    public $Name;

    /**
     * @var string Field type
     */
    public $Type;

    /**
     * @var string Table field description.
     */
    public $Comment;

    /**
     * @var string Snippet content.
     */
    public $Content;

    /**
     * @var string Snippet language.
     */
    public $Lang;

    /**
     * @param string $Name Field name.
     * @param string $Type Field type
     * @param string $Comment Table field description.
     * @param string $Content Snippet content.
     * @param string $Lang Snippet language.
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Comment",$param) and $param["Comment"] !== null) {
            $this->Comment = $param["Comment"];
        }

        if (array_key_exists("Content",$param) and $param["Content"] !== null) {
            $this->Content = $param["Content"];
        }

        if (array_key_exists("Lang",$param) and $param["Lang"] !== null) {
            $this->Lang = $param["Lang"];
        }
    }
}
