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

class GoogleCloudAiplatformV1DetectContentResponseC2paResult extends \Google\Model
{
  /**
   * Default unspecified outcome.
   */
  public const OUTCOME_OUTCOME_UNSPECIFIED = 'OUTCOME_UNSPECIFIED';
  /**
   * Valid C2PA Content Credentials manifest detected and verified.
   */
  public const OUTCOME_VALID_MANIFEST = 'VALID_MANIFEST';
  /**
   * No C2PA Content Credentials manifest found in the media.
   */
  public const OUTCOME_NOT_DETECTED = 'NOT_DETECTED';
  /**
   * C2PA manifest was found but failed cryptographic or structural validation.
   */
  public const OUTCOME_INVALID_MANIFEST = 'INVALID_MANIFEST';
  /**
   * Media format is not supported for C2PA extraction.
   */
  public const OUTCOME_UNSUPPORTED_FORMAT = 'UNSUPPORTED_FORMAT';
  protected $manifestType = GoogleCloudAiplatformV1DetectContentResponseC2paResultManifest::class;
  protected $manifestDataType = '';
  /**
   * Output only. Verification outcome for C2PA Content Credentials.
   *
   * @var string
   */
  public $outcome;

  /**
   * Output only. Verified C2PA manifest details, populated when outcome is
   * VALID_MANIFEST.
   *
   * @param GoogleCloudAiplatformV1DetectContentResponseC2paResultManifest $manifest
   */
  public function setManifest(GoogleCloudAiplatformV1DetectContentResponseC2paResultManifest $manifest)
  {
    $this->manifest = $manifest;
  }
  /**
   * @return GoogleCloudAiplatformV1DetectContentResponseC2paResultManifest
   */
  public function getManifest()
  {
    return $this->manifest;
  }
  /**
   * Output only. Verification outcome for C2PA Content Credentials.
   *
   * Accepted values: OUTCOME_UNSPECIFIED, VALID_MANIFEST, NOT_DETECTED,
   * INVALID_MANIFEST, UNSUPPORTED_FORMAT
   *
   * @param self::OUTCOME_* $outcome
   */
  public function setOutcome($outcome)
  {
    $this->outcome = $outcome;
  }
  /**
   * @return self::OUTCOME_*
   */
  public function getOutcome()
  {
    return $this->outcome;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudAiplatformV1DetectContentResponseC2paResult::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DetectContentResponseC2paResult');
