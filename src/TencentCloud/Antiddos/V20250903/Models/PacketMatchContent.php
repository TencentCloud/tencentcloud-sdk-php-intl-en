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
namespace TencentCloud\Antiddos\V20250903\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Packet matching content.
 *
 * @method string getType() Obtain <p>Format type of the match Value.</p><p>Valid values:</p><ul><li>string: Plaintext string.</li><li>hex: Hexadecimal string.</li></ul>
 * @method void setType(string $Type) Set <p>Format type of the match Value.</p><p>Valid values:</p><ul><li>string: Plaintext string.</li><li>hex: Hexadecimal string.</li></ul>
 * @method string getValue() Obtain <p>Match value. When Type=string, it is a plaintext string, for example, <code>GET /index</code>; When Type=hex, it is a hexadecimal string, for example, <code>0x7e2f68656c6c6f</code>.</p>
 * @method void setValue(string $Value) Set <p>Match value. When Type=string, it is a plaintext string, for example, <code>GET /index</code>; When Type=hex, it is a hexadecimal string, for example, <code>0x7e2f68656c6c6f</code>.</p>
 * @method integer getOffset() Obtain <p>Match start offset, calculated from the match start position (MatchBegin).</p><p>Value range: [0, 1500]</p><p>Unit: byte</p>
 * @method void setOffset(integer $Offset) Set <p>Match start offset, calculated from the match start position (MatchBegin).</p><p>Value range: [0, 1500]</p><p>Unit: byte</p>
 * @method integer getDepth() Obtain <p>Inspection depth, that is, the maximum number of bytes to inspect starting from Offset.</p><p>Value range: [0, 1500]</p><p>Unit: byte</p>
 * @method void setDepth(integer $Depth) Set <p>Inspection depth, that is, the maximum number of bytes to inspect starting from Offset.</p><p>Value range: [0, 1500]</p><p>Unit: byte</p>
 */
class PacketMatchContent extends AbstractModel
{
    /**
     * @var string <p>Format type of the match Value.</p><p>Valid values:</p><ul><li>string: Plaintext string.</li><li>hex: Hexadecimal string.</li></ul>
     */
    public $Type;

    /**
     * @var string <p>Match value. When Type=string, it is a plaintext string, for example, <code>GET /index</code>; When Type=hex, it is a hexadecimal string, for example, <code>0x7e2f68656c6c6f</code>.</p>
     */
    public $Value;

    /**
     * @var integer <p>Match start offset, calculated from the match start position (MatchBegin).</p><p>Value range: [0, 1500]</p><p>Unit: byte</p>
     */
    public $Offset;

    /**
     * @var integer <p>Inspection depth, that is, the maximum number of bytes to inspect starting from Offset.</p><p>Value range: [0, 1500]</p><p>Unit: byte</p>
     */
    public $Depth;

    /**
     * @param string $Type <p>Format type of the match Value.</p><p>Valid values:</p><ul><li>string: Plaintext string.</li><li>hex: Hexadecimal string.</li></ul>
     * @param string $Value <p>Match value. When Type=string, it is a plaintext string, for example, <code>GET /index</code>; When Type=hex, it is a hexadecimal string, for example, <code>0x7e2f68656c6c6f</code>.</p>
     * @param integer $Offset <p>Match start offset, calculated from the match start position (MatchBegin).</p><p>Value range: [0, 1500]</p><p>Unit: byte</p>
     * @param integer $Depth <p>Inspection depth, that is, the maximum number of bytes to inspect starting from Offset.</p><p>Value range: [0, 1500]</p><p>Unit: byte</p>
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Depth",$param) and $param["Depth"] !== null) {
            $this->Depth = $param["Depth"];
        }
    }
}
