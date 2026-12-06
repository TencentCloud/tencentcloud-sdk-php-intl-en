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
namespace TencentCloud\Cls\V20201016\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Reply, supporting multiple values
 *
 * @method string getFinishReason() Obtain <p>End flag, which can be stop, sensitive, or tool_calls.<br>stop indicates that the output ended normally.<br>sensitive indicates that the content failed security review.<br>tool_calls indicates a function call.</p><p>Note:<br>Some content may have been output, but the FinishReason value in a middle response segment is sensitive, indicating that the content failed security review. If your business scenario requires real-time text display, you need to withdraw the displayed content and replace it with a custom prompt, such as "I'm not able to answer this question. Let's talk about something else", to ensure the end-user experience.</p>
 * @method void setFinishReason(string $FinishReason) Set <p>End flag, which can be stop, sensitive, or tool_calls.<br>stop indicates that the output ended normally.<br>sensitive indicates that the content failed security review.<br>tool_calls indicates a function call.</p><p>Note:<br>Some content may have been output, but the FinishReason value in a middle response segment is sensitive, indicating that the content failed security review. If your business scenario requires real-time text display, you need to withdraw the displayed content and replace it with a custom prompt, such as "I'm not able to answer this question. Let's talk about something else", to ensure the end-user experience.</p>
 * @method Delta getDelta() Obtain <p>Incremental return value, used for streaming calls.</p>
 * @method void setDelta(Delta $Delta) Set <p>Incremental return value, used for streaming calls.</p>
 * @method Message getMessage() Obtain <p>Return value, used for non-streaming calls.</p>
 * @method void setMessage(Message $Message) Set <p>Return value, used for non-streaming calls.</p>
 * @method integer getIndex() Obtain <p>Index value, used for streaming calls.</p>
 * @method void setIndex(integer $Index) Set <p>Index value, used for streaming calls.</p>
 */
class Choice extends AbstractModel
{
    /**
     * @var string <p>End flag, which can be stop, sensitive, or tool_calls.<br>stop indicates that the output ended normally.<br>sensitive indicates that the content failed security review.<br>tool_calls indicates a function call.</p><p>Note:<br>Some content may have been output, but the FinishReason value in a middle response segment is sensitive, indicating that the content failed security review. If your business scenario requires real-time text display, you need to withdraw the displayed content and replace it with a custom prompt, such as "I'm not able to answer this question. Let's talk about something else", to ensure the end-user experience.</p>
     */
    public $FinishReason;

    /**
     * @var Delta <p>Incremental return value, used for streaming calls.</p>
     */
    public $Delta;

    /**
     * @var Message <p>Return value, used for non-streaming calls.</p>
     */
    public $Message;

    /**
     * @var integer <p>Index value, used for streaming calls.</p>
     */
    public $Index;

    /**
     * @param string $FinishReason <p>End flag, which can be stop, sensitive, or tool_calls.<br>stop indicates that the output ended normally.<br>sensitive indicates that the content failed security review.<br>tool_calls indicates a function call.</p><p>Note:<br>Some content may have been output, but the FinishReason value in a middle response segment is sensitive, indicating that the content failed security review. If your business scenario requires real-time text display, you need to withdraw the displayed content and replace it with a custom prompt, such as "I'm not able to answer this question. Let's talk about something else", to ensure the end-user experience.</p>
     * @param Delta $Delta <p>Incremental return value, used for streaming calls.</p>
     * @param Message $Message <p>Return value, used for non-streaming calls.</p>
     * @param integer $Index <p>Index value, used for streaming calls.</p>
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
        if (array_key_exists("FinishReason",$param) and $param["FinishReason"] !== null) {
            $this->FinishReason = $param["FinishReason"];
        }

        if (array_key_exists("Delta",$param) and $param["Delta"] !== null) {
            $this->Delta = new Delta();
            $this->Delta->deserialize($param["Delta"]);
        }

        if (array_key_exists("Message",$param) and $param["Message"] !== null) {
            $this->Message = new Message();
            $this->Message->deserialize($param["Message"]);
        }

        if (array_key_exists("Index",$param) and $param["Index"] !== null) {
            $this->Index = $param["Index"];
        }
    }
}
