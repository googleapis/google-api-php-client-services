<?php
/*
 * Copyright 2014 Google Inc.
 *
 * Licensed under the Apache License, Version 2.0 (the "License"); you may not
 * use this file except in compliance with the License. You may obtain a copy of
 * the License at
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS, WITHOUT
 * WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied. See the
 * License for the specific language governing permissions and limitations under
 * the License.
 */

namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FunctionResponsePart extends \Google\Model
{
  /**
   * Default value. The model uses its specific default processing strategy.
   */
  public const MEDIA_PROCESSING_MEDIA_PROCESSING_UNSPECIFIED = 'MEDIA_PROCESSING_UNSPECIFIED';
  /**
   * Fixed-rate frame extraction. The model extracts frames at a fixed rate and
   * places all of them into the context.
   */
  public const MEDIA_PROCESSING_STATIC = 'STATIC';
  /**
   * Model-driven dynamic navigation. The model dynamically navigates the media.
   * This is recommended for most use cases.
   */
  public const MEDIA_PROCESSING_AGENTIC = 'AGENTIC';
  protected $audioMetadataType = GoogleCloudAiplatformV1AudioMetadata::class;
  protected $audioMetadataDataType = '';
  protected $documentMetadataType = GoogleCloudAiplatformV1DocumentMediaMetadata::class;
  protected $documentMetadataDataType = '';
  protected $fileDataType = GoogleCloudAiplatformV1FunctionResponseFileData::class;
  protected $fileDataDataType = '';
  protected $inlineDataType = GoogleCloudAiplatformV1FunctionResponseBlob::class;
  protected $inlineDataDataType = '';
  /**
   * Optional. The strategy used by the model to process this part's media. This
   * field is only meaningful for video parts (`inline_data` or `file_data` with
   * a video MIME type). Non-video parts ignore this field.
   *
   * @var string
   */
  public $mediaProcessing;
  protected $mediaResolutionType = GoogleCloudAiplatformV1FunctionResponseMediaResolution::class;
  protected $mediaResolutionDataType = '';
  protected $spreadsheetMetadataType = GoogleCloudAiplatformV1SpreadsheetMetadata::class;
  protected $spreadsheetMetadataDataType = '';
  protected $videoMetadataType = GoogleCloudAiplatformV1FunctionResponseVideoMetadata::class;
  protected $videoMetadataDataType = '';

  /**
   * Optional. Audio metadata. The metadata should only be specified while the
   * audio data is presented in inline_data or file_data.
   *
   * @param GoogleCloudAiplatformV1AudioMetadata $audioMetadata
   */
  public function setAudioMetadata(GoogleCloudAiplatformV1AudioMetadata $audioMetadata)
  {
    $this->audioMetadata = $audioMetadata;
  }
  /**
   * @return GoogleCloudAiplatformV1AudioMetadata
   */
  public function getAudioMetadata()
  {
    return $this->audioMetadata;
  }
  /**
   * Optional. Document metadata. The metadata should only be specified while
   * the document data is presented in inline_data or file_data.
   *
   * @param GoogleCloudAiplatformV1DocumentMediaMetadata $documentMetadata
   */
  public function setDocumentMetadata(GoogleCloudAiplatformV1DocumentMediaMetadata $documentMetadata)
  {
    $this->documentMetadata = $documentMetadata;
  }
  /**
   * @return GoogleCloudAiplatformV1DocumentMediaMetadata
   */
  public function getDocumentMetadata()
  {
    return $this->documentMetadata;
  }
  /**
   * URI based data.
   *
   * @param GoogleCloudAiplatformV1FunctionResponseFileData $fileData
   */
  public function setFileData(GoogleCloudAiplatformV1FunctionResponseFileData $fileData)
  {
    $this->fileData = $fileData;
  }
  /**
   * @return GoogleCloudAiplatformV1FunctionResponseFileData
   */
  public function getFileData()
  {
    return $this->fileData;
  }
  /**
   * Inline media bytes.
   *
   * @param GoogleCloudAiplatformV1FunctionResponseBlob $inlineData
   */
  public function setInlineData(GoogleCloudAiplatformV1FunctionResponseBlob $inlineData)
  {
    $this->inlineData = $inlineData;
  }
  /**
   * @return GoogleCloudAiplatformV1FunctionResponseBlob
   */
  public function getInlineData()
  {
    return $this->inlineData;
  }
  /**
   * Optional. The strategy used by the model to process this part's media. This
   * field is only meaningful for video parts (`inline_data` or `file_data` with
   * a video MIME type). Non-video parts ignore this field.
   *
   * Accepted values: MEDIA_PROCESSING_UNSPECIFIED, STATIC, AGENTIC
   *
   * @param self::MEDIA_PROCESSING_* $mediaProcessing
   */
  public function setMediaProcessing($mediaProcessing)
  {
    $this->mediaProcessing = $mediaProcessing;
  }
  /**
   * @return self::MEDIA_PROCESSING_*
   */
  public function getMediaProcessing()
  {
    return $this->mediaProcessing;
  }
  /**
   * Optional. Media resolution for the input media.
   *
   * @param GoogleCloudAiplatformV1FunctionResponseMediaResolution $mediaResolution
   */
  public function setMediaResolution(GoogleCloudAiplatformV1FunctionResponseMediaResolution $mediaResolution)
  {
    $this->mediaResolution = $mediaResolution;
  }
  /**
   * @return GoogleCloudAiplatformV1FunctionResponseMediaResolution
   */
  public function getMediaResolution()
  {
    return $this->mediaResolution;
  }
  /**
   * Optional. Spreadsheet metadata. The metadata should only be specified while
   * the spreadsheet data is presented in inline_data or file_data.
   *
   * @param GoogleCloudAiplatformV1SpreadsheetMetadata $spreadsheetMetadata
   */
  public function setSpreadsheetMetadata(GoogleCloudAiplatformV1SpreadsheetMetadata $spreadsheetMetadata)
  {
    $this->spreadsheetMetadata = $spreadsheetMetadata;
  }
  /**
   * @return GoogleCloudAiplatformV1SpreadsheetMetadata
   */
  public function getSpreadsheetMetadata()
  {
    return $this->spreadsheetMetadata;
  }
  /**
   * Optional. Video metadata. The metadata should only be specified while the
   * video data is presented in inline_data or file_data.
   *
   * @param GoogleCloudAiplatformV1FunctionResponseVideoMetadata $videoMetadata
   */
  public function setVideoMetadata(GoogleCloudAiplatformV1FunctionResponseVideoMetadata $videoMetadata)
  {
    $this->videoMetadata = $videoMetadata;
  }
  /**
   * @return GoogleCloudAiplatformV1FunctionResponseVideoMetadata
   */
  public function getVideoMetadata()
  {
    return $this->videoMetadata;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudAiplatformV1FunctionResponsePart::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FunctionResponsePart');
