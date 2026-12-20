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
 * Model specification information
 *
 * @method string getTPM() Obtain Tokens processed Per Minute.
 * @method void setTPM(string $TPM) Set Tokens processed Per Minute.
 * @method string getQPM() Obtain Queries Per Minute.
 * @method void setQPM(string $QPM) Set Queries Per Minute.
 * @method string getMaxInputToken() Obtain Maximum input Token length.
 * @method void setMaxInputToken(string $MaxInputToken) Set Maximum input Token length.
 * @method string getMaxOutputToken() Obtain Maximum output Token length.
 * @method void setMaxOutputToken(string $MaxOutputToken) Set Maximum output Token length.
 * @method string getContextLength() Obtain Context window length.
 * @method void setContextLength(string $ContextLength) Set Context window length.
 * @method string getConcurrency() Obtain Number of concurrencies.
 * @method void setConcurrency(string $Concurrency) Set Number of concurrencies.
 * @method string getInputDescription() Obtain Input requirement description.
 * @method void setInputDescription(string $InputDescription) Set Input requirement description.
 */
class ModelSpec extends AbstractModel
{
    /**
     * @var string Tokens processed Per Minute.
     */
    public $TPM;

    /**
     * @var string Queries Per Minute.
     */
    public $QPM;

    /**
     * @var string Maximum input Token length.
     */
    public $MaxInputToken;

    /**
     * @var string Maximum output Token length.
     */
    public $MaxOutputToken;

    /**
     * @var string Context window length.
     */
    public $ContextLength;

    /**
     * @var string Number of concurrencies.
     */
    public $Concurrency;

    /**
     * @var string Input requirement description.
     */
    public $InputDescription;

    /**
     * @param string $TPM Tokens processed Per Minute.
     * @param string $QPM Queries Per Minute.
     * @param string $MaxInputToken Maximum input Token length.
     * @param string $MaxOutputToken Maximum output Token length.
     * @param string $ContextLength Context window length.
     * @param string $Concurrency Number of concurrencies.
     * @param string $InputDescription Input requirement description.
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
        if (array_key_exists("TPM",$param) and $param["TPM"] !== null) {
            $this->TPM = $param["TPM"];
        }

        if (array_key_exists("QPM",$param) and $param["QPM"] !== null) {
            $this->QPM = $param["QPM"];
        }

        if (array_key_exists("MaxInputToken",$param) and $param["MaxInputToken"] !== null) {
            $this->MaxInputToken = $param["MaxInputToken"];
        }

        if (array_key_exists("MaxOutputToken",$param) and $param["MaxOutputToken"] !== null) {
            $this->MaxOutputToken = $param["MaxOutputToken"];
        }

        if (array_key_exists("ContextLength",$param) and $param["ContextLength"] !== null) {
            $this->ContextLength = $param["ContextLength"];
        }

        if (array_key_exists("Concurrency",$param) and $param["Concurrency"] !== null) {
            $this->Concurrency = $param["Concurrency"];
        }

        if (array_key_exists("InputDescription",$param) and $param["InputDescription"] !== null) {
            $this->InputDescription = $param["InputDescription"];
        }
    }
}
