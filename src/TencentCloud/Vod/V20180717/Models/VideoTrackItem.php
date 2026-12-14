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
namespace TencentCloud\Vod\V20180717\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Video clip information of the video track.
 *
 * @method string getSourceMedia() Obtain Media material source of the video clip, which can be:
<li>VOD media file ID.</li>
<li>Download URL of other media files.</li>
Note: When you use the download URL of other media files as the material source and access control (such as hotlink protection) is enabled, you need to include access control parameters (such as the hotlink protection signature) in the URL.
 * @method void setSourceMedia(string $SourceMedia) Set Media material source of the video clip, which can be:
<li>VOD media file ID.</li>
<li>Download URL of other media files.</li>
Note: When you use the download URL of other media files as the material source and access control (such as hotlink protection) is enabled, you need to include access control parameters (such as the hotlink protection signature) in the URL.
 * @method float getSourceMediaStartTime() Obtain Start time of the video clip in the material file, in seconds. Default value: 0.
 * @method void setSourceMediaStartTime(float $SourceMediaStartTime) Set Start time of the video clip in the material file, in seconds. Default value: 0.
 * @method float getDuration() Obtain Duration of the video clip, in seconds. By default, the length of the video material itself is used, indicating that the entire material is captured. If the source file is an image, Duration must be greater than 0.
 * @method void setDuration(float $Duration) Set Duration of the video clip, in seconds. By default, the length of the video material itself is used, indicating that the entire material is captured. If the source file is an image, Duration must be greater than 0.
 * @method float getTargetDuration() Obtain Target duration of the video clip, in seconds.
<li>When TargetDuration is not specified or is set to 0, the target duration is the same as Duration.</li>
<li>When TargetDuration is set to a value greater than 0, the video clip will be sped up or slowed down so that the duration of the output clip equals TargetDuration.</li>
 * @method void setTargetDuration(float $TargetDuration) Set Target duration of the video clip, in seconds.
<li>When TargetDuration is not specified or is set to 0, the target duration is the same as Duration.</li>
<li>When TargetDuration is set to a value greater than 0, the video clip will be sped up or slowed down so that the duration of the output clip equals TargetDuration.</li>
 * @method string getCoordinateOrigin() Obtain Video origin position. Valid values:
<li>Center: The coordinate origin is the center position, such as the center of the canvas.</li>
Default value: Center.
 * @method void setCoordinateOrigin(string $CoordinateOrigin) Set Video origin position. Valid values:
<li>Center: The coordinate origin is the center position, such as the center of the canvas.</li>
Default value: Center.
 * @method string getXPos() Obtain Horizontal distance between the origin of the video clip and the origin of the canvas. Supports two formats: % and px.
<li>When the string ends with %, it indicates that XPos of the video clip is at the specified percentage of the canvas width. For example, 10% means XPos is 10% of the canvas width.</li>
<li>When the string ends with px, it indicates that the unit of XPos of the video clip is pixel. For example, 100px means XPos is 100 pixels.</li>
Default value: 0px.
 * @method void setXPos(string $XPos) Set Horizontal distance between the origin of the video clip and the origin of the canvas. Supports two formats: % and px.
<li>When the string ends with %, it indicates that XPos of the video clip is at the specified percentage of the canvas width. For example, 10% means XPos is 10% of the canvas width.</li>
<li>When the string ends with px, it indicates that the unit of XPos of the video clip is pixel. For example, 100px means XPos is 100 pixels.</li>
Default value: 0px.
 * @method string getYPos() Obtain Vertical distance between the origin of the video clip and the origin of the canvas. Supports two formats: % and px.
<li>When the string ends with %, it indicates that YPos of the video clip is at the specified percentage of the canvas height. For example, 10% means YPos is 10% of the canvas height.</li>
<li>When the string ends with px, it indicates that the unit of YPos of the video clip is pixel. For example, 100px means YPos is 100 pixels.</li>
Default value: 0px.
 * @method void setYPos(string $YPos) Set Vertical distance between the origin of the video clip and the origin of the canvas. Supports two formats: % and px.
<li>When the string ends with %, it indicates that YPos of the video clip is at the specified percentage of the canvas height. For example, 10% means YPos is 10% of the canvas height.</li>
<li>When the string ends with px, it indicates that the unit of YPos of the video clip is pixel. For example, 100px means YPos is 100 pixels.</li>
Default value: 0px.
 * @method string getWidth() Obtain Width of the video clip. Supports two formats: % and px.
<li>When the string ends with %, it indicates that Width of the video clip is a percentage of the canvas width. For example, 10% means Width is 10% of the canvas width.</li>
<li>When the string ends with px, it indicates that the unit of Width of the video clip is pixel. For example, 100px means Width is 100 pixels.</li>
<li>When both Width and Height are empty, the Width and Height of the video material itself are used.</li>
<li>When Width is empty and Height is not empty, Width is scaled proportionally.</li>
<li>When Width is not empty and Height is empty, Height is scaled proportionally.</li>
 * @method void setWidth(string $Width) Set Width of the video clip. Supports two formats: % and px.
<li>When the string ends with %, it indicates that Width of the video clip is a percentage of the canvas width. For example, 10% means Width is 10% of the canvas width.</li>
<li>When the string ends with px, it indicates that the unit of Width of the video clip is pixel. For example, 100px means Width is 100 pixels.</li>
<li>When both Width and Height are empty, the Width and Height of the video material itself are used.</li>
<li>When Width is empty and Height is not empty, Width is scaled proportionally.</li>
<li>When Width is not empty and Height is empty, Height is scaled proportionally.</li>
 * @method string getHeight() Obtain Height of the video clip. Supports two formats: % and px.
<li>When the string ends with %, it indicates that Height of the video clip is a percentage of the canvas height. For example, 10% means Height is 10% of the canvas height;
</li><li>When the string ends with px, it indicates that the unit of Height of the video clip is pixel. For example, 100px means Height is 100 pixels.</li>
<li>When both Width and Height are empty, the Width and Height of the video material itself are used.</li>
<li>When Width is empty and Height is not empty, Width is scaled proportionally.</li>
<li>When Width is not empty and Height is empty, Height is scaled proportionally.</li>
 * @method void setHeight(string $Height) Set Height of the video clip. Supports two formats: % and px.
<li>When the string ends with %, it indicates that Height of the video clip is a percentage of the canvas height. For example, 10% means Height is 10% of the canvas height;
</li><li>When the string ends with px, it indicates that the unit of Height of the video clip is pixel. For example, 100px means Height is 100 pixels.</li>
<li>When both Width and Height are empty, the Width and Height of the video material itself are used.</li>
<li>When Width is empty and Height is not empty, Width is scaled proportionally.</li>
<li>When Width is not empty and Height is empty, Height is scaled proportionally.</li>
 * @method array getAudioOperations() Obtain Performs operations on the audio, such as muting.
 * @method void setAudioOperations(array $AudioOperations) Set Performs operations on the audio, such as muting.
 * @method array getImageOperations() Obtain Performs operations on the image, such as image rotation.
 * @method void setImageOperations(array $ImageOperations) Set Performs operations on the image, such as image rotation.
 */
class VideoTrackItem extends AbstractModel
{
    /**
     * @var string Media material source of the video clip, which can be:
<li>VOD media file ID.</li>
<li>Download URL of other media files.</li>
Note: When you use the download URL of other media files as the material source and access control (such as hotlink protection) is enabled, you need to include access control parameters (such as the hotlink protection signature) in the URL.
     */
    public $SourceMedia;

    /**
     * @var float Start time of the video clip in the material file, in seconds. Default value: 0.
     */
    public $SourceMediaStartTime;

    /**
     * @var float Duration of the video clip, in seconds. By default, the length of the video material itself is used, indicating that the entire material is captured. If the source file is an image, Duration must be greater than 0.
     */
    public $Duration;

    /**
     * @var float Target duration of the video clip, in seconds.
<li>When TargetDuration is not specified or is set to 0, the target duration is the same as Duration.</li>
<li>When TargetDuration is set to a value greater than 0, the video clip will be sped up or slowed down so that the duration of the output clip equals TargetDuration.</li>
     */
    public $TargetDuration;

    /**
     * @var string Video origin position. Valid values:
<li>Center: The coordinate origin is the center position, such as the center of the canvas.</li>
Default value: Center.
     */
    public $CoordinateOrigin;

    /**
     * @var string Horizontal distance between the origin of the video clip and the origin of the canvas. Supports two formats: % and px.
<li>When the string ends with %, it indicates that XPos of the video clip is at the specified percentage of the canvas width. For example, 10% means XPos is 10% of the canvas width.</li>
<li>When the string ends with px, it indicates that the unit of XPos of the video clip is pixel. For example, 100px means XPos is 100 pixels.</li>
Default value: 0px.
     */
    public $XPos;

    /**
     * @var string Vertical distance between the origin of the video clip and the origin of the canvas. Supports two formats: % and px.
<li>When the string ends with %, it indicates that YPos of the video clip is at the specified percentage of the canvas height. For example, 10% means YPos is 10% of the canvas height.</li>
<li>When the string ends with px, it indicates that the unit of YPos of the video clip is pixel. For example, 100px means YPos is 100 pixels.</li>
Default value: 0px.
     */
    public $YPos;

    /**
     * @var string Width of the video clip. Supports two formats: % and px.
<li>When the string ends with %, it indicates that Width of the video clip is a percentage of the canvas width. For example, 10% means Width is 10% of the canvas width.</li>
<li>When the string ends with px, it indicates that the unit of Width of the video clip is pixel. For example, 100px means Width is 100 pixels.</li>
<li>When both Width and Height are empty, the Width and Height of the video material itself are used.</li>
<li>When Width is empty and Height is not empty, Width is scaled proportionally.</li>
<li>When Width is not empty and Height is empty, Height is scaled proportionally.</li>
     */
    public $Width;

    /**
     * @var string Height of the video clip. Supports two formats: % and px.
<li>When the string ends with %, it indicates that Height of the video clip is a percentage of the canvas height. For example, 10% means Height is 10% of the canvas height;
</li><li>When the string ends with px, it indicates that the unit of Height of the video clip is pixel. For example, 100px means Height is 100 pixels.</li>
<li>When both Width and Height are empty, the Width and Height of the video material itself are used.</li>
<li>When Width is empty and Height is not empty, Width is scaled proportionally.</li>
<li>When Width is not empty and Height is empty, Height is scaled proportionally.</li>
     */
    public $Height;

    /**
     * @var array Performs operations on the audio, such as muting.
     */
    public $AudioOperations;

    /**
     * @var array Performs operations on the image, such as image rotation.
     */
    public $ImageOperations;

    /**
     * @param string $SourceMedia Media material source of the video clip, which can be:
<li>VOD media file ID.</li>
<li>Download URL of other media files.</li>
Note: When you use the download URL of other media files as the material source and access control (such as hotlink protection) is enabled, you need to include access control parameters (such as the hotlink protection signature) in the URL.
     * @param float $SourceMediaStartTime Start time of the video clip in the material file, in seconds. Default value: 0.
     * @param float $Duration Duration of the video clip, in seconds. By default, the length of the video material itself is used, indicating that the entire material is captured. If the source file is an image, Duration must be greater than 0.
     * @param float $TargetDuration Target duration of the video clip, in seconds.
<li>When TargetDuration is not specified or is set to 0, the target duration is the same as Duration.</li>
<li>When TargetDuration is set to a value greater than 0, the video clip will be sped up or slowed down so that the duration of the output clip equals TargetDuration.</li>
     * @param string $CoordinateOrigin Video origin position. Valid values:
<li>Center: The coordinate origin is the center position, such as the center of the canvas.</li>
Default value: Center.
     * @param string $XPos Horizontal distance between the origin of the video clip and the origin of the canvas. Supports two formats: % and px.
<li>When the string ends with %, it indicates that XPos of the video clip is at the specified percentage of the canvas width. For example, 10% means XPos is 10% of the canvas width.</li>
<li>When the string ends with px, it indicates that the unit of XPos of the video clip is pixel. For example, 100px means XPos is 100 pixels.</li>
Default value: 0px.
     * @param string $YPos Vertical distance between the origin of the video clip and the origin of the canvas. Supports two formats: % and px.
<li>When the string ends with %, it indicates that YPos of the video clip is at the specified percentage of the canvas height. For example, 10% means YPos is 10% of the canvas height.</li>
<li>When the string ends with px, it indicates that the unit of YPos of the video clip is pixel. For example, 100px means YPos is 100 pixels.</li>
Default value: 0px.
     * @param string $Width Width of the video clip. Supports two formats: % and px.
<li>When the string ends with %, it indicates that Width of the video clip is a percentage of the canvas width. For example, 10% means Width is 10% of the canvas width.</li>
<li>When the string ends with px, it indicates that the unit of Width of the video clip is pixel. For example, 100px means Width is 100 pixels.</li>
<li>When both Width and Height are empty, the Width and Height of the video material itself are used.</li>
<li>When Width is empty and Height is not empty, Width is scaled proportionally.</li>
<li>When Width is not empty and Height is empty, Height is scaled proportionally.</li>
     * @param string $Height Height of the video clip. Supports two formats: % and px.
<li>When the string ends with %, it indicates that Height of the video clip is a percentage of the canvas height. For example, 10% means Height is 10% of the canvas height;
</li><li>When the string ends with px, it indicates that the unit of Height of the video clip is pixel. For example, 100px means Height is 100 pixels.</li>
<li>When both Width and Height are empty, the Width and Height of the video material itself are used.</li>
<li>When Width is empty and Height is not empty, Width is scaled proportionally.</li>
<li>When Width is not empty and Height is empty, Height is scaled proportionally.</li>
     * @param array $AudioOperations Performs operations on the audio, such as muting.
     * @param array $ImageOperations Performs operations on the image, such as image rotation.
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
        if (array_key_exists("SourceMedia",$param) and $param["SourceMedia"] !== null) {
            $this->SourceMedia = $param["SourceMedia"];
        }

        if (array_key_exists("SourceMediaStartTime",$param) and $param["SourceMediaStartTime"] !== null) {
            $this->SourceMediaStartTime = $param["SourceMediaStartTime"];
        }

        if (array_key_exists("Duration",$param) and $param["Duration"] !== null) {
            $this->Duration = $param["Duration"];
        }

        if (array_key_exists("TargetDuration",$param) and $param["TargetDuration"] !== null) {
            $this->TargetDuration = $param["TargetDuration"];
        }

        if (array_key_exists("CoordinateOrigin",$param) and $param["CoordinateOrigin"] !== null) {
            $this->CoordinateOrigin = $param["CoordinateOrigin"];
        }

        if (array_key_exists("XPos",$param) and $param["XPos"] !== null) {
            $this->XPos = $param["XPos"];
        }

        if (array_key_exists("YPos",$param) and $param["YPos"] !== null) {
            $this->YPos = $param["YPos"];
        }

        if (array_key_exists("Width",$param) and $param["Width"] !== null) {
            $this->Width = $param["Width"];
        }

        if (array_key_exists("Height",$param) and $param["Height"] !== null) {
            $this->Height = $param["Height"];
        }

        if (array_key_exists("AudioOperations",$param) and $param["AudioOperations"] !== null) {
            $this->AudioOperations = [];
            foreach ($param["AudioOperations"] as $key => $value){
                $obj = new AudioTransform();
                $obj->deserialize($value);
                array_push($this->AudioOperations, $obj);
            }
        }

        if (array_key_exists("ImageOperations",$param) and $param["ImageOperations"] !== null) {
            $this->ImageOperations = [];
            foreach ($param["ImageOperations"] as $key => $value){
                $obj = new ImageTransform();
                $obj->deserialize($value);
                array_push($this->ImageOperations, $obj);
            }
        }
    }
}
