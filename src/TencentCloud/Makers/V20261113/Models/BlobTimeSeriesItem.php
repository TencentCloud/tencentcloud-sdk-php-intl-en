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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Blob request and traffic time series data points
 *
 * @method string getTimeBucket() Obtain <p>Time bucket identifier.</p>
 * @method void setTimeBucket(string $TimeBucket) Set <p>Time bucket identifier.</p>
 * @method integer getSimpleOps() Obtain <p>Number of simple (read) operations.</p>
 * @method void setSimpleOps(integer $SimpleOps) Set <p>Number of simple (read) operations.</p>
 * @method integer getComplexOps() Obtain <p>Number of complex (write) operations.</p>
 * @method void setComplexOps(integer $ComplexOps) Set <p>Number of complex (write) operations.</p>
 * @method integer getEgressBytes() Obtain <p>Public network outbound traffic (bytes).</p>
 * @method void setEgressBytes(integer $EgressBytes) Set <p>Public network outbound traffic (bytes).</p>
 * @method integer getIngressBytes() Obtain <p>Inbound traffic (bytes).</p>
 * @method void setIngressBytes(integer $IngressBytes) Set <p>Inbound traffic (bytes).</p>
 */
class BlobTimeSeriesItem extends AbstractModel
{
    /**
     * @var string <p>Time bucket identifier.</p>
     */
    public $TimeBucket;

    /**
     * @var integer <p>Number of simple (read) operations.</p>
     */
    public $SimpleOps;

    /**
     * @var integer <p>Number of complex (write) operations.</p>
     */
    public $ComplexOps;

    /**
     * @var integer <p>Public network outbound traffic (bytes).</p>
     */
    public $EgressBytes;

    /**
     * @var integer <p>Inbound traffic (bytes).</p>
     */
    public $IngressBytes;

    /**
     * @param string $TimeBucket <p>Time bucket identifier.</p>
     * @param integer $SimpleOps <p>Number of simple (read) operations.</p>
     * @param integer $ComplexOps <p>Number of complex (write) operations.</p>
     * @param integer $EgressBytes <p>Public network outbound traffic (bytes).</p>
     * @param integer $IngressBytes <p>Inbound traffic (bytes).</p>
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
        if (array_key_exists("TimeBucket",$param) and $param["TimeBucket"] !== null) {
            $this->TimeBucket = $param["TimeBucket"];
        }

        if (array_key_exists("SimpleOps",$param) and $param["SimpleOps"] !== null) {
            $this->SimpleOps = $param["SimpleOps"];
        }

        if (array_key_exists("ComplexOps",$param) and $param["ComplexOps"] !== null) {
            $this->ComplexOps = $param["ComplexOps"];
        }

        if (array_key_exists("EgressBytes",$param) and $param["EgressBytes"] !== null) {
            $this->EgressBytes = $param["EgressBytes"];
        }

        if (array_key_exists("IngressBytes",$param) and $param["IngressBytes"] !== null) {
            $this->IngressBytes = $param["IngressBytes"];
        }
    }
}
