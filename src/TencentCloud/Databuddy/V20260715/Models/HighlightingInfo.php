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
 * Highlight information.
 *
 * @method string getAssetName() Obtain <p>Asset name.</p>
 * @method void setAssetName(string $AssetName) Set <p>Asset name.</p>
 * @method string getFullName() Obtain <p>Asset full name.</p>
 * @method void setFullName(string $FullName) Set <p>Asset full name.</p>
 * @method string getComment() Obtain <p>Description.</p>
 * @method void setComment(string $Comment) Set <p>Description.</p>
 * @method array getCodeFragments() Obtain <p>Code snippet.</p>
 * @method void setCodeFragments(array $CodeFragments) Set <p>Code snippet.</p>
 * @method array getTextFragments() Obtain <p>Text snippet.</p>
 * @method void setTextFragments(array $TextFragments) Set <p>Text snippet.</p>
 * @method array getTags() Obtain <p>Tag (deprecated).</p>
 * @method void setTags(array $Tags) Set <p>Tag (deprecated).</p>
 * @method array getTagFragments() Obtain <p>Tag.</p>
 * @method void setTagFragments(array $TagFragments) Set <p>Tag.</p>
 * @method array getAliasFragments() Obtain <p>List of alias highlight snippets. Use case: When an asset alias matches a keyword, highlight snippets with <em></em> tags are returned for frontend rendering.</p>
 * @method void setAliasFragments(array $AliasFragments) Set <p>List of alias highlight snippets. Use case: When an asset alias matches a keyword, highlight snippets with <em></em> tags are returned for frontend rendering.</p>
 */
class HighlightingInfo extends AbstractModel
{
    /**
     * @var string <p>Asset name.</p>
     */
    public $AssetName;

    /**
     * @var string <p>Asset full name.</p>
     */
    public $FullName;

    /**
     * @var string <p>Description.</p>
     */
    public $Comment;

    /**
     * @var array <p>Code snippet.</p>
     */
    public $CodeFragments;

    /**
     * @var array <p>Text snippet.</p>
     */
    public $TextFragments;

    /**
     * @var array <p>Tag (deprecated).</p>
     */
    public $Tags;

    /**
     * @var array <p>Tag.</p>
     */
    public $TagFragments;

    /**
     * @var array <p>List of alias highlight snippets. Use case: When an asset alias matches a keyword, highlight snippets with <em></em> tags are returned for frontend rendering.</p>
     */
    public $AliasFragments;

    /**
     * @param string $AssetName <p>Asset name.</p>
     * @param string $FullName <p>Asset full name.</p>
     * @param string $Comment <p>Description.</p>
     * @param array $CodeFragments <p>Code snippet.</p>
     * @param array $TextFragments <p>Text snippet.</p>
     * @param array $Tags <p>Tag (deprecated).</p>
     * @param array $TagFragments <p>Tag.</p>
     * @param array $AliasFragments <p>List of alias highlight snippets. Use case: When an asset alias matches a keyword, highlight snippets with <em></em> tags are returned for frontend rendering.</p>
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
        if (array_key_exists("AssetName",$param) and $param["AssetName"] !== null) {
            $this->AssetName = $param["AssetName"];
        }

        if (array_key_exists("FullName",$param) and $param["FullName"] !== null) {
            $this->FullName = $param["FullName"];
        }

        if (array_key_exists("Comment",$param) and $param["Comment"] !== null) {
            $this->Comment = $param["Comment"];
        }

        if (array_key_exists("CodeFragments",$param) and $param["CodeFragments"] !== null) {
            $this->CodeFragments = [];
            foreach ($param["CodeFragments"] as $key => $value){
                $obj = new Fragment();
                $obj->deserialize($value);
                array_push($this->CodeFragments, $obj);
            }
        }

        if (array_key_exists("TextFragments",$param) and $param["TextFragments"] !== null) {
            $this->TextFragments = [];
            foreach ($param["TextFragments"] as $key => $value){
                $obj = new Fragment();
                $obj->deserialize($value);
                array_push($this->TextFragments, $obj);
            }
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new TagInfo();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("TagFragments",$param) and $param["TagFragments"] !== null) {
            $this->TagFragments = [];
            foreach ($param["TagFragments"] as $key => $value){
                $obj = new TagInfo();
                $obj->deserialize($value);
                array_push($this->TagFragments, $obj);
            }
        }

        if (array_key_exists("AliasFragments",$param) and $param["AliasFragments"] !== null) {
            $this->AliasFragments = $param["AliasFragments"];
        }
    }
}
