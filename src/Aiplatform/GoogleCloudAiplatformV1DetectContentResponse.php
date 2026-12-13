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

class GoogleCloudAiplatformV1DetectContentResponse extends \Google\Collection
{
  /**
   * Default unspecified likelihood.
   */
  public const AI_GENERATED_LIKELIHOOD_AI_GENERATED_LIKELIHOOD_UNSPECIFIED = 'AI_GENERATED_LIKELIHOOD_UNSPECIFIED';
  /**
   * Very low likelihood that the content is AI-generated or AI-modified.
   */
  public const AI_GENERATED_LIKELIHOOD_VERY_LOW = 'VERY_LOW';
  /**
   * Low likelihood that the content is AI-generated or AI-modified.
   */
  public const AI_GENERATED_LIKELIHOOD_LOW = 'LOW';
  /**
   * Medium likelihood that the content is AI-generated or AI-modified.
   */
  public const AI_GENERATED_LIKELIHOOD_MEDIUM = 'MEDIUM';
  /**
   * High likelihood that the content is AI-generated or AI-modified.
   */
  public const AI_GENERATED_LIKELIHOOD_HIGH = 'HIGH';
  /**
   * Very high likelihood that the content is AI-generated or AI-modified.
   */
  public const AI_GENERATED_LIKELIHOOD_VERY_HIGH = 'VERY_HIGH';
  protected $collection_key = 'c2pa';
  /**
   * Output only. Categorical likelihood that the content was generated or
   * modified by AI.
   *
   * @var string
   */
  public $aiGeneratedLikelihood;
  protected $c2paType = GoogleCloudAiplatformV1DetectContentResponseC2paResult::class;
  protected $c2paDataType = 'array';
  /**
   * Output only. Version of the detection pipeline that produced the verdict
   * (for example, `ai-content-detection@001`).
   *
   * @var string
   */
  public $modelVersion;
  /**
   * Output only. Unique identifier for the detection response.
   *
   * @var string
   */
  public $responseId;

  /**
   * Output only. Categorical likelihood that the content was generated or
   * modified by AI.
   *
   * Accepted values: AI_GENERATED_LIKELIHOOD_UNSPECIFIED, VERY_LOW, LOW,
   * MEDIUM, HIGH, VERY_HIGH
   *
   * @param self::AI_GENERATED_LIKELIHOOD_* $aiGeneratedLikelihood
   */
  public function setAiGeneratedLikelihood($aiGeneratedLikelihood)
  {
    $this->aiGeneratedLikelihood = $aiGeneratedLikelihood;
  }
  /**
   * @return self::AI_GENERATED_LIKELIHOOD_*
   */
  public function getAiGeneratedLikelihood()
  {
    return $this->aiGeneratedLikelihood;
  }
  /**
   * Output only. C2PA Content Credentials verification results.
   *
   * @param GoogleCloudAiplatformV1DetectContentResponseC2paResult[] $c2pa
   */
  public function setC2pa($c2pa)
  {
    $this->c2pa = $c2pa;
  }
  /**
   * @return GoogleCloudAiplatformV1DetectContentResponseC2paResult[]
   */
  public function getC2pa()
  {
    return $this->c2pa;
  }
  /**
   * Output only. Version of the detection pipeline that produced the verdict
   * (for example, `ai-content-detection@001`).
   *
   * @param string $modelVersion
   */
  public function setModelVersion($modelVersion)
  {
    $this->modelVersion = $modelVersion;
  }
  /**
   * @return string
   */
  public function getModelVersion()
  {
    return $this->modelVersion;
  }
  /**
   * Output only. Unique identifier for the detection response.
   *
   * @param string $responseId
   */
  public function setResponseId($responseId)
  {
    $this->responseId = $responseId;
  }
  /**
   * @return string
   */
  public function getResponseId()
  {
    return $this->responseId;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudAiplatformV1DetectContentResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DetectContentResponse');
