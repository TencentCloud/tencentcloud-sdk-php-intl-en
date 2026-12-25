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
 * DescribeLogAnalysisKafkaTopics request structure.
 *
 * @method string getRegionId() Obtain <p>ID of the region where the CKafka instance resides, for example, ap-guangzhou.</p>
 * @method void setRegionId(string $RegionId) Set <p>ID of the region where the CKafka instance resides, for example, ap-guangzhou.</p>
 * @method string getInstance() Obtain <p>ID of the CKafka instance for the Topic to query, for example, CKafka-7ghz3q2m.</p>
 * @method void setInstance(string $Instance) Set <p>ID of the CKafka instance for the Topic to query, for example, CKafka-7ghz3q2m.</p>
 * @method string getCkafkaUin() Obtain <p>UIN of the account to which the CKafka resource belongs. When called by the current account, it must match the UIN of the login account.</p>
 * @method void setCkafkaUin(string $CkafkaUin) Set <p>UIN of the account to which the CKafka resource belongs. When called by the current account, it must match the UIN of the login account.</p>
 * @method array getMemberId() Obtain <p>Group account member id</p>
 * @method void setMemberId(array $MemberId) Set <p>Group account member id</p>
 */
class DescribeLogAnalysisKafkaTopicsRequest extends AbstractModel
{
    /**
     * @var string <p>ID of the region where the CKafka instance resides, for example, ap-guangzhou.</p>
     */
    public $RegionId;

    /**
     * @var string <p>ID of the CKafka instance for the Topic to query, for example, CKafka-7ghz3q2m.</p>
     */
    public $Instance;

    /**
     * @var string <p>UIN of the account to which the CKafka resource belongs. When called by the current account, it must match the UIN of the login account.</p>
     */
    public $CkafkaUin;

    /**
     * @var array <p>Group account member id</p>
     */
    public $MemberId;

    /**
     * @param string $RegionId <p>ID of the region where the CKafka instance resides, for example, ap-guangzhou.</p>
     * @param string $Instance <p>ID of the CKafka instance for the Topic to query, for example, CKafka-7ghz3q2m.</p>
     * @param string $CkafkaUin <p>UIN of the account to which the CKafka resource belongs. When called by the current account, it must match the UIN of the login account.</p>
     * @param array $MemberId <p>Group account member id</p>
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
        if (array_key_exists("RegionId",$param) and $param["RegionId"] !== null) {
            $this->RegionId = $param["RegionId"];
        }

        if (array_key_exists("Instance",$param) and $param["Instance"] !== null) {
            $this->Instance = $param["Instance"];
        }

        if (array_key_exists("CkafkaUin",$param) and $param["CkafkaUin"] !== null) {
            $this->CkafkaUin = $param["CkafkaUin"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }
    }
}
