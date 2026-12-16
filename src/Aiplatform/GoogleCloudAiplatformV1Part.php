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

class GoogleCloudAiplatformV1Part extends \Google\Model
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
  protected $audioTranscriptionType = GoogleCloudAiplatformV1AudioTranscription::class;
  protected $audioTranscriptionDataType = '';
  protected $codeExecutionResultType = GoogleCloudAiplatformV1CodeExecutionResult::class;
  protected $codeExecutionResultDataType = '';
  protected $documentMetadataType = GoogleCloudAiplatformV1DocumentMediaMetadata::class;
  protected $documentMetadataDataType = '';
  protected $executableCodeType = GoogleCloudAiplatformV1ExecutableCode::class;
  protected $executableCodeDataType = '';
  protected $fileDataType = GoogleCloudAiplatformV1FileData::class;
  protected $fileDataDataType = '';
  protected $functionCallType = GoogleCloudAiplatformV1FunctionCall::class;
  protected $functionCallDataType = '';
  protected $functionResponseType = GoogleCloudAiplatformV1FunctionResponse::class;
  protected $functionResponseDataType = '';
  protected $imageMetadataType = GoogleCloudAiplatformV1ImageMetadata::class;
  protected $imageMetadataDataType = '';
  protected $inlineDataType = GoogleCloudAiplatformV1Blob::class;
  protected $inlineDataDataType = '';
  /**
   * Optional. The strategy used by the model to process this part's media. This
   * field is only meaningful for video parts (`inline_data` or `file_data` with
   * a video MIME type). Non-video parts ignore this field.
   *
   * @var string
   */
  public $mediaProcessing;
  protected $mediaResolutionType = GoogleCloudAiplatformV1PartMediaResolution::class;
  protected $mediaResolutionDataType = '';
  protected $speechMetadataType = GoogleCloudAiplatformV1SpeechMetadata::class;
  protected $speechMetadataDataType = '';
  protected $spreadsheetMetadataType = GoogleCloudAiplatformV1SpreadsheetMetadata::class;
  protected $spreadsheetMetadataDataType = '';
  /**
   * Optional. The text content of the part. When sent from the VSCode Gemini
   * Code Assist extension, references to @mentioned items will be converted to
   * markdown boldface text. For example `@my-repo` will be converted to and
   * sent as `**my-repo**` by the IDE agent.
   *
   * @var string
   */
  public $text;
  /**
   * Optional. Indicates whether the `part` represents the model's thought
   * process or reasoning.
   *
   * @var bool
   */
  public $thought;
  /**
   * Optional. An opaque signature for the thought so it can be reused in
   * subsequent requests.
   *
   * @var string
   */
  public $thoughtSignature;
  protected $toolCallType = GoogleCloudAiplatformV1PartToolCall::class;
  protected $toolCallDataType = '';
  protected $toolResponseType = GoogleCloudAiplatformV1PartToolResponse::class;
  protected $toolResponseDataType = '';
  protected $videoMetadataType = GoogleCloudAiplatformV1VideoMetadata::class;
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
   * Optional. Audio (input or output) transcription. This is only set when this
   * `Part` contains audio data.
   *
   * @param GoogleCloudAiplatformV1AudioTranscription $audioTranscription
   */
  public function setAudioTranscription(GoogleCloudAiplatformV1AudioTranscription $audioTranscription)
  {
    $this->audioTranscription = $audioTranscription;
  }
  /**
   * @return GoogleCloudAiplatformV1AudioTranscription
   */
  public function getAudioTranscription()
  {
    return $this->audioTranscription;
  }
  /**
   * Optional. The result of executing the ExecutableCode.
   *
   * @param GoogleCloudAiplatformV1CodeExecutionResult $codeExecutionResult
   */
  public function setCodeExecutionResult(GoogleCloudAiplatformV1CodeExecutionResult $codeExecutionResult)
  {
    $this->codeExecutionResult = $codeExecutionResult;
  }
  /**
   * @return GoogleCloudAiplatformV1CodeExecutionResult
   */
  public function getCodeExecutionResult()
  {
    return $this->codeExecutionResult;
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
   * Optional. Code generated by the model that is intended to be executed.
   *
   * @param GoogleCloudAiplatformV1ExecutableCode $executableCode
   */
  public function setExecutableCode(GoogleCloudAiplatformV1ExecutableCode $executableCode)
  {
    $this->executableCode = $executableCode;
  }
  /**
   * @return GoogleCloudAiplatformV1ExecutableCode
   */
  public function getExecutableCode()
  {
    return $this->executableCode;
  }
  /**
   * Optional. The URI-based data of the part. This can be used to include files
   * from Google Cloud Storage.
   *
   * @param GoogleCloudAiplatformV1FileData $fileData
   */
  public function setFileData(GoogleCloudAiplatformV1FileData $fileData)
  {
    $this->fileData = $fileData;
  }
  /**
   * @return GoogleCloudAiplatformV1FileData
   */
  public function getFileData()
  {
    return $this->fileData;
  }
  /**
   * Optional. A predicted function call returned from the model. This contains
   * the name of the function to call and the arguments to pass to the function.
   *
   * @param GoogleCloudAiplatformV1FunctionCall $functionCall
   */
  public function setFunctionCall(GoogleCloudAiplatformV1FunctionCall $functionCall)
  {
    $this->functionCall = $functionCall;
  }
  /**
   * @return GoogleCloudAiplatformV1FunctionCall
   */
  public function getFunctionCall()
  {
    return $this->functionCall;
  }
  /**
   * Optional. The result of a function call. This is used to provide the model
   * with the result of a function call that it predicted.
   *
   * @param GoogleCloudAiplatformV1FunctionResponse $functionResponse
   */
  public function setFunctionResponse(GoogleCloudAiplatformV1FunctionResponse $functionResponse)
  {
    $this->functionResponse = $functionResponse;
  }
  /**
   * @return GoogleCloudAiplatformV1FunctionResponse
   */
  public function getFunctionResponse()
  {
    return $this->functionResponse;
  }
  /**
   * Optional. Metadata describing how the model uses an input image. Only valid
   * on parts that contain an image.
   *
   * @param GoogleCloudAiplatformV1ImageMetadata $imageMetadata
   */
  public function setImageMetadata(GoogleCloudAiplatformV1ImageMetadata $imageMetadata)
  {
    $this->imageMetadata = $imageMetadata;
  }
  /**
   * @return GoogleCloudAiplatformV1ImageMetadata
   */
  public function getImageMetadata()
  {
    return $this->imageMetadata;
  }
  /**
   * Optional. The inline data content of the part. This can be used to include
   * images, audio, or video in a request.
   *
   * @param GoogleCloudAiplatformV1Blob $inlineData
   */
  public function setInlineData(GoogleCloudAiplatformV1Blob $inlineData)
  {
    $this->inlineData = $inlineData;
  }
  /**
   * @return GoogleCloudAiplatformV1Blob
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
   * per part media resolution. Media resolution for the input media.
   *
   * @param GoogleCloudAiplatformV1PartMediaResolution $mediaResolution
   */
  public function setMediaResolution(GoogleCloudAiplatformV1PartMediaResolution $mediaResolution)
  {
    $this->mediaResolution = $mediaResolution;
  }
  /**
   * @return GoogleCloudAiplatformV1PartMediaResolution
   */
  public function getMediaResolution()
  {
    return $this->mediaResolution;
  }
  /**
   * Optional. Turn-level metadata for speech generation (e.g. Daikon
   * speaker/style). May be set alongside `text` to attach speaker and style
   * information to a text part.
   *
   * @param GoogleCloudAiplatformV1SpeechMetadata $speechMetadata
   */
  public function setSpeechMetadata(GoogleCloudAiplatformV1SpeechMetadata $speechMetadata)
  {
    $this->speechMetadata = $speechMetadata;
  }
  /**
   * @return GoogleCloudAiplatformV1SpeechMetadata
   */
  public function getSpeechMetadata()
  {
    return $this->speechMetadata;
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
   * Optional. The text content of the part. When sent from the VSCode Gemini
   * Code Assist extension, references to @mentioned items will be converted to
   * markdown boldface text. For example `@my-repo` will be converted to and
   * sent as `**my-repo**` by the IDE agent.
   *
   * @param string $text
   */
  public function setText($text)
  {
    $this->text = $text;
  }
  /**
   * @return string
   */
  public function getText()
  {
    return $this->text;
  }
  /**
   * Optional. Indicates whether the `part` represents the model's thought
   * process or reasoning.
   *
   * @param bool $thought
   */
  public function setThought($thought)
  {
    $this->thought = $thought;
  }
  /**
   * @return bool
   */
  public function getThought()
  {
    return $this->thought;
  }
  /**
   * Optional. An opaque signature for the thought so it can be reused in
   * subsequent requests.
   *
   * @param string $thoughtSignature
   */
  public function setThoughtSignature($thoughtSignature)
  {
    $this->thoughtSignature = $thoughtSignature;
  }
  /**
   * @return string
   */
  public function getThoughtSignature()
  {
    return $this->thoughtSignature;
  }
  /**
   * Optional. Server-side tool call. This field is populated when the model
   * predicts a tool invocation that should be executed on the server. The
   * client is expected to echo this message back to the API.
   *
   * @param GoogleCloudAiplatformV1PartToolCall $toolCall
   */
  public function setToolCall(GoogleCloudAiplatformV1PartToolCall $toolCall)
  {
    $this->toolCall = $toolCall;
  }
  /**
   * @return GoogleCloudAiplatformV1PartToolCall
   */
  public function getToolCall()
  {
    return $this->toolCall;
  }
  /**
   * Optional. The output from a server-side `ToolCall` execution. The server
   * populates this field with the results of executing the corresponding
   * `ToolCall`. The client should pass this message back to the API in a
   * subsequent turn along with the corresponding `ToolCall`.
   *
   * @param GoogleCloudAiplatformV1PartToolResponse $toolResponse
   */
  public function setToolResponse(GoogleCloudAiplatformV1PartToolResponse $toolResponse)
  {
    $this->toolResponse = $toolResponse;
  }
  /**
   * @return GoogleCloudAiplatformV1PartToolResponse
   */
  public function getToolResponse()
  {
    return $this->toolResponse;
  }
  /**
   * Optional. Video metadata. The metadata should only be specified while the
   * video data is presented in inline_data or file_data.
   *
   * @param GoogleCloudAiplatformV1VideoMetadata $videoMetadata
   */
  public function setVideoMetadata(GoogleCloudAiplatformV1VideoMetadata $videoMetadata)
  {
    $this->videoMetadata = $videoMetadata;
  }
  /**
   * @return GoogleCloudAiplatformV1VideoMetadata
   */
  public function getVideoMetadata()
  {
    return $this->videoMetadata;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudAiplatformV1Part::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Part');
