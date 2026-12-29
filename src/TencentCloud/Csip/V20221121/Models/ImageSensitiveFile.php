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
 * Image sensitive file information
 *
 * @method integer getId() Obtain <p>Image Id.</p>
 * @method void setId(integer $Id) Set <p>Image Id.</p>
 * @method string getLayerId() Obtain <p>Image layer Id.</p>
 * @method void setLayerId(string $LayerId) Set <p>Image layer Id.</p>
 * @method array getCategory() Obtain <p>Category.</p>
 * @method void setCategory(array $Category) Set <p>Category.</p>
 * @method string getLevel() Obtain <p>Risk level.</p><p>Valid values:</p><ul><li>1: Low risk</li><li>2: Medium risk</li><li>3: High risk</li><li>4: Critical risk</li></ul>
 * @method void setLevel(string $Level) Set <p>Risk level.</p><p>Valid values:</p><ul><li>1: Low risk</li><li>2: Medium risk</li><li>3: High risk</li><li>4: Critical risk</li></ul>
 * @method string getFirstFoundTime() Obtain <p>First discovery time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
 * @method void setFirstFoundTime(string $FirstFoundTime) Set <p>First discovery time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
 * @method string getLatestFoundTime() Obtain <p>Latest discovery time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
 * @method void setLatestFoundTime(string $LatestFoundTime) Set <p>Latest discovery time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
 * @method string getFilePath() Obtain <p>File path.</p>
 * @method void setFilePath(string $FilePath) Set <p>File path.</p>
 * @method string getFileName() Obtain <p>File name.</p>
 * @method void setFileName(string $FileName) Set <p>File name.</p>
 * @method integer getAffectedRegistryImageCount() Obtain <p>Number of affected repository images.</p>
 * @method void setAffectedRegistryImageCount(integer $AffectedRegistryImageCount) Set <p>Number of affected repository images.</p>
 * @method integer getAffectedCICDImageCount() Obtain <p>Number of affected CICD images.</p>
 * @method void setAffectedCICDImageCount(integer $AffectedCICDImageCount) Set <p>Number of affected CICD images.</p>
 * @method string getFileMd5() Obtain <p>md5 of the risky file.</p>
 * @method void setFileMd5(string $FileMd5) Set <p>md5 of the risky file.</p>
 * @method string getSecretFileAggId() Obtain <p>Aggregate id of risky files.</p>
 * @method void setSecretFileAggId(string $SecretFileAggId) Set <p>Aggregate id of risky files.</p>
 */
class ImageSensitiveFile extends AbstractModel
{
    /**
     * @var integer <p>Image Id.</p>
     */
    public $Id;

    /**
     * @var string <p>Image layer Id.</p>
     */
    public $LayerId;

    /**
     * @var array <p>Category.</p>
     */
    public $Category;

    /**
     * @var string <p>Risk level.</p><p>Valid values:</p><ul><li>1: Low risk</li><li>2: Medium risk</li><li>3: High risk</li><li>4: Critical risk</li></ul>
     */
    public $Level;

    /**
     * @var string <p>First discovery time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
     */
    public $FirstFoundTime;

    /**
     * @var string <p>Latest discovery time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
     */
    public $LatestFoundTime;

    /**
     * @var string <p>File path.</p>
     */
    public $FilePath;

    /**
     * @var string <p>File name.</p>
     */
    public $FileName;

    /**
     * @var integer <p>Number of affected repository images.</p>
     */
    public $AffectedRegistryImageCount;

    /**
     * @var integer <p>Number of affected CICD images.</p>
     */
    public $AffectedCICDImageCount;

    /**
     * @var string <p>md5 of the risky file.</p>
     */
    public $FileMd5;

    /**
     * @var string <p>Aggregate id of risky files.</p>
     */
    public $SecretFileAggId;

    /**
     * @param integer $Id <p>Image Id.</p>
     * @param string $LayerId <p>Image layer Id.</p>
     * @param array $Category <p>Category.</p>
     * @param string $Level <p>Risk level.</p><p>Valid values:</p><ul><li>1: Low risk</li><li>2: Medium risk</li><li>3: High risk</li><li>4: Critical risk</li></ul>
     * @param string $FirstFoundTime <p>First discovery time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
     * @param string $LatestFoundTime <p>Latest discovery time.</p><p>Parameter format: YYYY-MM-DD hh:mm:ss</p>
     * @param string $FilePath <p>File path.</p>
     * @param string $FileName <p>File name.</p>
     * @param integer $AffectedRegistryImageCount <p>Number of affected repository images.</p>
     * @param integer $AffectedCICDImageCount <p>Number of affected CICD images.</p>
     * @param string $FileMd5 <p>md5 of the risky file.</p>
     * @param string $SecretFileAggId <p>Aggregate id of risky files.</p>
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

        if (array_key_exists("LayerId",$param) and $param["LayerId"] !== null) {
            $this->LayerId = $param["LayerId"];
        }

        if (array_key_exists("Category",$param) and $param["Category"] !== null) {
            $this->Category = $param["Category"];
        }

        if (array_key_exists("Level",$param) and $param["Level"] !== null) {
            $this->Level = $param["Level"];
        }

        if (array_key_exists("FirstFoundTime",$param) and $param["FirstFoundTime"] !== null) {
            $this->FirstFoundTime = $param["FirstFoundTime"];
        }

        if (array_key_exists("LatestFoundTime",$param) and $param["LatestFoundTime"] !== null) {
            $this->LatestFoundTime = $param["LatestFoundTime"];
        }

        if (array_key_exists("FilePath",$param) and $param["FilePath"] !== null) {
            $this->FilePath = $param["FilePath"];
        }

        if (array_key_exists("FileName",$param) and $param["FileName"] !== null) {
            $this->FileName = $param["FileName"];
        }

        if (array_key_exists("AffectedRegistryImageCount",$param) and $param["AffectedRegistryImageCount"] !== null) {
            $this->AffectedRegistryImageCount = $param["AffectedRegistryImageCount"];
        }

        if (array_key_exists("AffectedCICDImageCount",$param) and $param["AffectedCICDImageCount"] !== null) {
            $this->AffectedCICDImageCount = $param["AffectedCICDImageCount"];
        }

        if (array_key_exists("FileMd5",$param) and $param["FileMd5"] !== null) {
            $this->FileMd5 = $param["FileMd5"];
        }

        if (array_key_exists("SecretFileAggId",$param) and $param["SecretFileAggId"] !== null) {
            $this->SecretFileAggId = $param["SecretFileAggId"];
        }
    }
}
