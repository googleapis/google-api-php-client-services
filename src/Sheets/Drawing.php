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

namespace Google\Service\Sheets;

class Drawing extends \Google\Model
{
  /**
   * The ID of the drawing.
   *
   * @var int
   */
  public $drawingId;
  protected $positionType = EmbeddedObjectPosition::class;
  protected $positionDataType = '';

  /**
   * The ID of the drawing.
   *
   * @param int $drawingId
   */
  public function setDrawingId($drawingId)
  {
    $this->drawingId = $drawingId;
  }
  /**
   * @return int
   */
  public function getDrawingId()
  {
    return $this->drawingId;
  }
  /**
   * The position of the drawing. Note that drawing can be positioned only on
   * existing sheet. Also, width and height of drawing can be automatically
   * adjusted to keep it within permitted limits.
   *
   * @param EmbeddedObjectPosition $position
   */
  public function setPosition(EmbeddedObjectPosition $position)
  {
    $this->position = $position;
  }
  /**
   * @return EmbeddedObjectPosition
   */
  public function getPosition()
  {
    return $this->position;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Drawing::class, 'Google_Service_Sheets_Drawing');
