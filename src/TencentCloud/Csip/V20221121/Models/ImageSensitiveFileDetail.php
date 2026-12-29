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
 * Image sensitive file information details
 *
 * @method integer getId() Obtain <p>Image Id.</p>
 * @method void setId(integer $Id) Set <p>Image Id.</p>
 * @method string getFilePath() Obtain <p>Sensitive file path.</p>
 * @method void setFilePath(string $FilePath) Set <p>Sensitive file path.</p>
 * @method string getFileName() Obtain <p>Sensitive file name.</p>
 * @method void setFileName(string $FileName) Set <p>Sensitive file name.</p>
 * @method string getFileMd5() Obtain <p>md5 of the sensitive file.</p>
 * @method void setFileMd5(string $FileMd5) Set <p>md5 of the sensitive file.</p>
 * @method string getLayerId() Obtain <p>Image layer Id.</p>
 * @method void setLayerId(string $LayerId) Set <p>Image layer Id.</p>
 * @method array getCategory() Obtain <p>Hit rule category.</p>
 * @method void setCategory(array $Category) Set <p>Hit rule category.</p>
 * @method string getLevel() Obtain <p>Risk level.</p><p>Valid values:</p><ul><li>1: Low risk</li><li>2: Medium risk</li><li>3: High risk</li><li>4: Critical risk</li></ul>
 * @method void setLevel(string $Level) Set <p>Risk level.</p><p>Valid values:</p><ul><li>1: Low risk</li><li>2: Medium risk</li><li>3: High risk</li><li>4: Critical risk</li></ul>
 * @method string getFirstFoundTime() Obtain <p>Time when the risk is first detected.</p><p>Format: YYYY-MM-DD hh:mm:ss</p>
 * @method void setFirstFoundTime(string $FirstFoundTime) Set <p>Time when the risk is first detected.</p><p>Format: YYYY-MM-DD hh:mm:ss</p>
 * @method string getLatestFoundTime() Obtain <p>Time when the risk is last detected.</p><p>Format: YYYY-MM-DD hh:mm:ss</p>
 * @method void setLatestFoundTime(string $LatestFoundTime) Set <p>Time when the risk is last detected.</p><p>Format: YYYY-MM-DD hh:mm:ss</p>
 * @method array getMatchDetails() Obtain <p>Sensitive file hit details.</p>
 * @method void setMatchDetails(array $MatchDetails) Set <p>Sensitive file hit details.</p>
 * @method string getSecretFileAggId() Obtain <p>Sensitive file aggregation id.</p>
 * @method void setSecretFileAggId(string $SecretFileAggId) Set <p>Sensitive file aggregation id.</p>
 * @method integer getAffectedRegistryImageCount() Obtain <p>Number of affected repository images.</p>
 * @method void setAffectedRegistryImageCount(integer $AffectedRegistryImageCount) Set <p>Number of affected repository images.</p>
 * @method integer getAffectedCICDImageCount() Obtain <p>Number of affected CICD images.</p>
 * @method void setAffectedCICDImageCount(integer $AffectedCICDImageCount) Set <p>Number of affected CICD images.</p>
 */
class ImageSensitiveFileDetail extends AbstractModel
{
    /**
     * @var integer <p>Image Id.</p>
     */
    public $Id;

    /**
     * @var string <p>Sensitive file path.</p>
     */
    public $FilePath;

    /**
     * @var string <p>Sensitive file name.</p>
     */
    public $FileName;

    /**
     * @var string <p>md5 of the sensitive file.</p>
     */
    public $FileMd5;

    /**
     * @var string <p>Image layer Id.</p>
     */
    public $LayerId;

    /**
     * @var array <p>Hit rule category.</p>
     */
    public $Category;

    /**
     * @var string <p>Risk level.</p><p>Valid values:</p><ul><li>1: Low risk</li><li>2: Medium risk</li><li>3: High risk</li><li>4: Critical risk</li></ul>
     */
    public $Level;

    /**
     * @var string <p>Time when the risk is first detected.</p><p>Format: YYYY-MM-DD hh:mm:ss</p>
     */
    public $FirstFoundTime;

    /**
     * @var string <p>Time when the risk is last detected.</p><p>Format: YYYY-MM-DD hh:mm:ss</p>
     */
    public $LatestFoundTime;

    /**
     * @var array <p>Sensitive file hit details.</p>
     */
    public $MatchDetails;

    /**
     * @var string <p>Sensitive file aggregation id.</p>
     */
    public $SecretFileAggId;

    /**
     * @var integer <p>Number of affected repository images.</p>
     */
    public $AffectedRegistryImageCount;

    /**
     * @var integer <p>Number of affected CICD images.</p>
     */
    public $AffectedCICDImageCount;

    /**
     * @param integer $Id <p>Image Id.</p>
     * @param string $FilePath <p>Sensitive file path.</p>
     * @param string $FileName <p>Sensitive file name.</p>
     * @param string $FileMd5 <p>md5 of the sensitive file.</p>
     * @param string $LayerId <p>Image layer Id.</p>
     * @param array $Category <p>Hit rule category.</p>
     * @param string $Level <p>Risk level.</p><p>Valid values:</p><ul><li>1: Low risk</li><li>2: Medium risk</li><li>3: High risk</li><li>4: Critical risk</li></ul>
     * @param string $FirstFoundTime <p>Time when the risk is first detected.</p><p>Format: YYYY-MM-DD hh:mm:ss</p>
     * @param string $LatestFoundTime <p>Time when the risk is last detected.</p><p>Format: YYYY-MM-DD hh:mm:ss</p>
     * @param array $MatchDetails <p>Sensitive file hit details.</p>
     * @param string $SecretFileAggId <p>Sensitive file aggregation id.</p>
     * @param integer $AffectedRegistryImageCount <p>Number of affected repository images.</p>
     * @param integer $AffectedCICDImageCount <p>Number of affected CICD images.</p>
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

        if (array_key_exists("FilePath",$param) and $param["FilePath"] !== null) {
            $this->FilePath = $param["FilePath"];
        }

        if (array_key_exists("FileName",$param) and $param["FileName"] !== null) {
            $this->FileName = $param["FileName"];
        }

        if (array_key_exists("FileMd5",$param) and $param["FileMd5"] !== null) {
            $this->FileMd5 = $param["FileMd5"];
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

        if (array_key_exists("MatchDetails",$param) and $param["MatchDetails"] !== null) {
            $this->MatchDetails = [];
            foreach ($param["MatchDetails"] as $key => $value){
                $obj = new ImageSensitiveFileMatchDetail();
                $obj->deserialize($value);
                array_push($this->MatchDetails, $obj);
            }
        }

        if (array_key_exists("SecretFileAggId",$param) and $param["SecretFileAggId"] !== null) {
            $this->SecretFileAggId = $param["SecretFileAggId"];
        }

        if (array_key_exists("AffectedRegistryImageCount",$param) and $param["AffectedRegistryImageCount"] !== null) {
            $this->AffectedRegistryImageCount = $param["AffectedRegistryImageCount"];
        }

        if (array_key_exists("AffectedCICDImageCount",$param) and $param["AffectedCICDImageCount"] !== null) {
            $this->AffectedCICDImageCount = $param["AffectedCICDImageCount"];
        }
    }
}
