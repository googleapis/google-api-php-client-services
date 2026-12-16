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

class GoogleCloudAiplatformV1ImageMetadata extends \Google\Model
{
  /**
   * Default value. No masked-editing role is assigned to the image.
   */
  public const REFERENCE_TYPE_REFERENCE_TYPE_UNSPECIFIED = 'REFERENCE_TYPE_UNSPECIFIED';
  /**
   * The image to edit; the mask is applied to it. At most one per turn. If no
   * image is marked, the model selects the image to edit.
   */
  public const REFERENCE_TYPE_BASE_IMAGE = 'BASE_IMAGE';
  /**
   * A mask over the base image. White pixels mark the area to edit. Exactly one
   * per masked edit; must match the base image's size.
   */
  public const REFERENCE_TYPE_MASK = 'MASK';
  /**
   * Optional. How the model uses this image.
   *
   * @var string
   */
  public $referenceType;

  /**
   * Optional. How the model uses this image.
   *
   * Accepted values: REFERENCE_TYPE_UNSPECIFIED, BASE_IMAGE, MASK
   *
   * @param self::REFERENCE_TYPE_* $referenceType
   */
  public function setReferenceType($referenceType)
  {
    $this->referenceType = $referenceType;
  }
  /**
   * @return self::REFERENCE_TYPE_*
   */
  public function getReferenceType()
  {
    return $this->referenceType;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudAiplatformV1ImageMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ImageMetadata');
