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
 * Unified search field information.
 *
 * @method string getName() Obtain <p>Field name</p>
 * @method void setName(string $Name) Set <p>Field name</p>
 * @method string getComment() Obtain <p>Field description</p>
 * @method void setComment(string $Comment) Set <p>Field description</p>
 * @method string getType() Obtain <p>Field type</p>
 * @method void setType(string $Type) Set <p>Field type</p>
 * @method string getLang() Obtain <p>Language type</p>
 * @method void setLang(string $Lang) Set <p>Language type</p>
 * @method string getContent() Obtain <p>Field content or code snippet</p>
 * @method void setContent(string $Content) Set <p>Field content or code snippet</p>
 * @method array getSampleValues() Obtain <p>Field sample value</p>
 * @method void setSampleValues(array $SampleValues) Set <p>Field sample value</p>
 */
class FieldInfo extends AbstractModel
{
    /**
     * @var string <p>Field name</p>
     */
    public $Name;

    /**
     * @var string <p>Field description</p>
     */
    public $Comment;

    /**
     * @var string <p>Field type</p>
     */
    public $Type;

    /**
     * @var string <p>Language type</p>
     */
    public $Lang;

    /**
     * @var string <p>Field content or code snippet</p>
     */
    public $Content;

    /**
     * @var array <p>Field sample value</p>
     */
    public $SampleValues;

    /**
     * @param string $Name <p>Field name</p>
     * @param string $Comment <p>Field description</p>
     * @param string $Type <p>Field type</p>
     * @param string $Lang <p>Language type</p>
     * @param string $Content <p>Field content or code snippet</p>
     * @param array $SampleValues <p>Field sample value</p>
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

        if (array_key_exists("Comment",$param) and $param["Comment"] !== null) {
            $this->Comment = $param["Comment"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Lang",$param) and $param["Lang"] !== null) {
            $this->Lang = $param["Lang"];
        }

        if (array_key_exists("Content",$param) and $param["Content"] !== null) {
            $this->Content = $param["Content"];
        }

        if (array_key_exists("SampleValues",$param) and $param["SampleValues"] !== null) {
            $this->SampleValues = $param["SampleValues"];
        }
    }
}
