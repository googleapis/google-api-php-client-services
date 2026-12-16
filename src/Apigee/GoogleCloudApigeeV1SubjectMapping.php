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

namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SubjectMapping extends \Google\Collection
{
  protected $collection_key = 'fallbackClaims';
  /**
   * Optional. Claims tried in order when `source_claim` is absent.
   *
   * @var string[]
   */
  public $fallbackClaims;
  /**
   * Optional. If set, the mapped subject is also sent in this request
   * parameter, for example `requested_subject`.
   *
   * @var string
   */
  public $requestParam;
  /**
   * Required. A claim verified at ingress, for example `email`.
   *
   * @var string
   */
  public $sourceClaim;
  /**
   * Optional. RFC 8693 `subject_token_type`. Defaults to
   * `urn:ietf:params:oauth:token-type:jwt`.
   *
   * @var string
   */
  public $subjectTokenType;
  protected $transformType = GoogleCloudApigeeV1SubjectMappingTransform::class;
  protected $transformDataType = '';

  /**
   * Optional. Claims tried in order when `source_claim` is absent.
   *
   * @param string[] $fallbackClaims
   */
  public function setFallbackClaims($fallbackClaims)
  {
    $this->fallbackClaims = $fallbackClaims;
  }
  /**
   * @return string[]
   */
  public function getFallbackClaims()
  {
    return $this->fallbackClaims;
  }
  /**
   * Optional. If set, the mapped subject is also sent in this request
   * parameter, for example `requested_subject`.
   *
   * @param string $requestParam
   */
  public function setRequestParam($requestParam)
  {
    $this->requestParam = $requestParam;
  }
  /**
   * @return string
   */
  public function getRequestParam()
  {
    return $this->requestParam;
  }
  /**
   * Required. A claim verified at ingress, for example `email`.
   *
   * @param string $sourceClaim
   */
  public function setSourceClaim($sourceClaim)
  {
    $this->sourceClaim = $sourceClaim;
  }
  /**
   * @return string
   */
  public function getSourceClaim()
  {
    return $this->sourceClaim;
  }
  /**
   * Optional. RFC 8693 `subject_token_type`. Defaults to
   * `urn:ietf:params:oauth:token-type:jwt`.
   *
   * @param string $subjectTokenType
   */
  public function setSubjectTokenType($subjectTokenType)
  {
    $this->subjectTokenType = $subjectTokenType;
  }
  /**
   * @return string
   */
  public function getSubjectTokenType()
  {
    return $this->subjectTokenType;
  }
  /**
   * Optional. Optional rewrite of the selected value.
   *
   * @param GoogleCloudApigeeV1SubjectMappingTransform $transform
   */
  public function setTransform(GoogleCloudApigeeV1SubjectMappingTransform $transform)
  {
    $this->transform = $transform;
  }
  /**
   * @return GoogleCloudApigeeV1SubjectMappingTransform
   */
  public function getTransform()
  {
    return $this->transform;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudApigeeV1SubjectMapping::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SubjectMapping');
