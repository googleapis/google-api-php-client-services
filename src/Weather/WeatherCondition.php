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

namespace Google\Service\Weather;

class WeatherCondition extends \Google\Model
{
  /**
   * The weather condition is unspecified.
   */
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  /**
   * No clouds.
   */
  public const TYPE_CLEAR = 'CLEAR';
  /**
   * Periodic clouds.
   */
  public const TYPE_MOSTLY_CLEAR = 'MOSTLY_CLEAR';
  /**
   * Party cloudy (some clouds).
   */
  public const TYPE_PARTLY_CLOUDY = 'PARTLY_CLOUDY';
  /**
   * Mostly cloudy (more clouds than sun).
   */
  public const TYPE_MOSTLY_CLOUDY = 'MOSTLY_CLOUDY';
  /**
   * Cloudy (all clouds, no sun).
   */
  public const TYPE_CLOUDY = 'CLOUDY';
  /**
   * High wind.
   */
  public const TYPE_WINDY = 'WINDY';
  /**
   * High wind with precipitation.
   */
  public const TYPE_WIND_AND_RAIN = 'WIND_AND_RAIN';
  /**
   * Light intermittent rain.
   */
  public const TYPE_LIGHT_RAIN_SHOWERS = 'LIGHT_RAIN_SHOWERS';
  /**
   * Chance of intermittent rain.
   */
  public const TYPE_CHANCE_OF_SHOWERS = 'CHANCE_OF_SHOWERS';
  /**
   * Intermittent rain.
   */
  public const TYPE_SCATTERED_SHOWERS = 'SCATTERED_SHOWERS';
  /**
   * Showers are considered to be rainfall that has a shorter duration than
   * rain, and is characterized by suddenness in terms of start and stop times,
   * and rapid changes in intensity.
   */
  public const TYPE_RAIN_SHOWERS = 'RAIN_SHOWERS';
  /**
   * Intense showers.
   */
  public const TYPE_HEAVY_RAIN_SHOWERS = 'HEAVY_RAIN_SHOWERS';
  /**
   * Rain (light to moderate in quantity).
   */
  public const TYPE_LIGHT_TO_MODERATE_RAIN = 'LIGHT_TO_MODERATE_RAIN';
  /**
   * Rain (moderate to heavy in quantity).
   */
  public const TYPE_MODERATE_TO_HEAVY_RAIN = 'MODERATE_TO_HEAVY_RAIN';
  /**
   * Moderate rain.
   */
  public const TYPE_RAIN = 'RAIN';
  /**
   * Light rain.
   */
  public const TYPE_LIGHT_RAIN = 'LIGHT_RAIN';
  /**
   * Heavy rain.
   */
  public const TYPE_HEAVY_RAIN = 'HEAVY_RAIN';
  /**
   * Rain periodically heavy.
   */
  public const TYPE_RAIN_PERIODICALLY_HEAVY = 'RAIN_PERIODICALLY_HEAVY';
  /**
   * Light snow that is falling at varying intensities for brief periods of
   * time.
   */
  public const TYPE_LIGHT_SNOW_SHOWERS = 'LIGHT_SNOW_SHOWERS';
  /**
   * Chance of snow showers.
   */
  public const TYPE_CHANCE_OF_SNOW_SHOWERS = 'CHANCE_OF_SNOW_SHOWERS';
  /**
   * Snow that is falling at varying intensities for brief periods of time.
   */
  public const TYPE_SCATTERED_SNOW_SHOWERS = 'SCATTERED_SNOW_SHOWERS';
  /**
   * Snow showers.
   */
  public const TYPE_SNOW_SHOWERS = 'SNOW_SHOWERS';
  /**
   * Heavy snow showers.
   */
  public const TYPE_HEAVY_SNOW_SHOWERS = 'HEAVY_SNOW_SHOWERS';
  /**
   * Light to moderate snow.
   */
  public const TYPE_LIGHT_TO_MODERATE_SNOW = 'LIGHT_TO_MODERATE_SNOW';
  /**
   * Moderate to heavy snow.
   */
  public const TYPE_MODERATE_TO_HEAVY_SNOW = 'MODERATE_TO_HEAVY_SNOW';
  /**
   * Moderate snow.
   */
  public const TYPE_SNOW = 'SNOW';
  /**
   * Light snow.
   */
  public const TYPE_LIGHT_SNOW = 'LIGHT_SNOW';
  /**
   * Heavy snow.
   */
  public const TYPE_HEAVY_SNOW = 'HEAVY_SNOW';
  /**
   * Snow with possible thunder and lightning.
   */
  public const TYPE_SNOWSTORM = 'SNOWSTORM';
  /**
   * Snow, at times heavy.
   */
  public const TYPE_SNOW_PERIODICALLY_HEAVY = 'SNOW_PERIODICALLY_HEAVY';
  /**
   * Heavy snow with possible thunder and lightning.
   */
  public const TYPE_HEAVY_SNOW_STORM = 'HEAVY_SNOW_STORM';
  /**
   * Snow with intense wind.
   */
  public const TYPE_BLOWING_SNOW = 'BLOWING_SNOW';
  /**
   * Rain and snow mix.
   */
  public const TYPE_RAIN_AND_SNOW = 'RAIN_AND_SNOW';
  /**
   * Hail.
   */
  public const TYPE_HAIL = 'HAIL';
  /**
   * Hail that is falling at varying intensities for brief periods of time.
   */
  public const TYPE_HAIL_SHOWERS = 'HAIL_SHOWERS';
  /**
   * Thunderstorm.
   */
  public const TYPE_THUNDERSTORM = 'THUNDERSTORM';
  /**
   * A shower of rain accompanied by thunder and lightning.
   */
  public const TYPE_THUNDERSHOWER = 'THUNDERSHOWER';
  /**
   * Light thunderstorm rain.
   */
  public const TYPE_LIGHT_THUNDERSTORM_RAIN = 'LIGHT_THUNDERSTORM_RAIN';
  /**
   * Thunderstorms that has rain in various intensities for brief periods of
   * time.
   */
  public const TYPE_SCATTERED_THUNDERSTORMS = 'SCATTERED_THUNDERSTORMS';
  /**
   * Heavy thunderstorm.
   */
  public const TYPE_HEAVY_THUNDERSTORM = 'HEAVY_THUNDERSTORM';
  /**
   * Clear after fog in the morning. This value is only returned for locations
   * in Japan and South Korea.
   */
  public const TYPE_CLEAR_AFTER_FOG_IN_THE_MORNING = 'CLEAR_AFTER_FOG_IN_THE_MORNING';
  /**
   * Clear but later turning cloudy. This value is only returned for locations
   * in Japan and South Korea.
   */
  public const TYPE_CLEAR_BUT_LATER_TURNING_CLOUDY = 'CLEAR_BUT_LATER_TURNING_CLOUDY';
  /**
   * Clear but later turning to rain and snow, with rain as the main
   * constituent. This value is only returned for locations in Japan and South
   * Korea.
   */
  public const TYPE_CLEAR_BUT_LATER_TURNING_TO_RAIN_AND_SNOW_MAIN_CONSTITUENT_RAIN = 'CLEAR_BUT_LATER_TURNING_TO_RAIN_AND_SNOW_MAIN_CONSTITUENT_RAIN';
  /**
   * Clear but later turning to snow and rain, with snow as the main
   * constituent. This value is only returned for locations in Japan and South
   * Korea.
   */
  public const TYPE_CLEAR_BUT_LATER_TURNING_TO_SNOW_AND_RAIN_MAIN_CONSTITUENT_SNOW = 'CLEAR_BUT_LATER_TURNING_TO_SNOW_AND_RAIN_MAIN_CONSTITUENT_SNOW';
  /**
   * Clear but thunderstorms later. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_CLEAR_BUT_THUNDERSTORMS_LATER = 'CLEAR_BUT_THUNDERSTORMS_LATER';
  /**
   * Clear in the morning but cloudy in the evening. This value is only returned
   * for locations in Japan and South Korea.
   */
  public const TYPE_CLEAR_IN_THE_MORNING_BUT_CLOUDY_IN_THE_EVENING = 'CLEAR_IN_THE_MORNING_BUT_CLOUDY_IN_THE_EVENING';
  /**
   * Clear in the morning with brief rain in the evening. This value is only
   * returned for locations in Japan and South Korea.
   */
  public const TYPE_CLEAR_IN_THE_MORNING_WITH_BRIEF_RAIN_IN_THE_EVENING = 'CLEAR_IN_THE_MORNING_WITH_BRIEF_RAIN_IN_THE_EVENING';
  /**
   * Clear morning with brief rain. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_CLEAR_MORNING_WITH_BRIEF_RAIN = 'CLEAR_MORNING_WITH_BRIEF_RAIN';
  /**
   * Clear with brief rain. This value is only returned for locations in Japan
   * and South Korea.
   */
  public const TYPE_CLEAR_WITH_BRIEF_RAIN = 'CLEAR_WITH_BRIEF_RAIN';
  /**
   * Clear with brief rain and snow, with rain as the main constituent. This
   * value is only returned for locations in Japan and South Korea.
   */
  public const TYPE_CLEAR_WITH_BRIEF_RAIN_AND_SNOW_RAIN_AS_MAIN_CONSTITUENT = 'CLEAR_WITH_BRIEF_RAIN_AND_SNOW_RAIN_AS_MAIN_CONSTITUENT';
  /**
   * Clear with brief rain later. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_CLEAR_WITH_BRIEF_RAIN_LATER = 'CLEAR_WITH_BRIEF_RAIN_LATER';
  /**
   * Clear with brief snow. This value is only returned for locations in Japan
   * and South Korea.
   */
  public const TYPE_CLEAR_WITH_BRIEF_SNOW = 'CLEAR_WITH_BRIEF_SNOW';
  /**
   * Clear with brief snow and rain, with snow as the main constituent. This
   * value is only returned for locations in Japan and South Korea.
   */
  public const TYPE_CLEAR_WITH_BRIEF_SNOW_AND_RAIN_SNOW_AS_MAIN_CONSTITUENT = 'CLEAR_WITH_BRIEF_SNOW_AND_RAIN_SNOW_AS_MAIN_CONSTITUENT';
  /**
   * Clear with brief snow later. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_CLEAR_WITH_BRIEF_SNOW_LATER = 'CLEAR_WITH_BRIEF_SNOW_LATER';
  /**
   * Clear with periodic clouds later. This field is only returned for locations
   * in Japan and South Korea.
   */
  public const TYPE_CLEAR_WITH_PERIODIC_CLOUDS_LATER = 'CLEAR_WITH_PERIODIC_CLOUDS_LATER';
  /**
   * Clear with periodic rain. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_CLEAR_WITH_PERIODIC_RAIN = 'CLEAR_WITH_PERIODIC_RAIN';
  /**
   * Clear with periodic rain accompanied by thunder. This value is only
   * returned for locations in Japan and South Korea.
   */
  public const TYPE_CLEAR_WITH_PERIODIC_RAIN_ACCOMPANIED_BY_THUNDER = 'CLEAR_WITH_PERIODIC_RAIN_ACCOMPANIED_BY_THUNDER';
  /**
   * Clear with periodic rain and snow, with rain as the main constituent. This
   * value is only returned for locations in Japan and South Korea.
   */
  public const TYPE_CLEAR_WITH_PERIODIC_RAIN_AND_SNOW_RAIN_AS_MAIN_CONSTITUENT = 'CLEAR_WITH_PERIODIC_RAIN_AND_SNOW_RAIN_AS_MAIN_CONSTITUENT';
  /**
   * Clear with periodic rain later. This value is only returned for locations
   * in Japan and South Korea.
   */
  public const TYPE_CLEAR_WITH_PERIODIC_RAIN_LATER = 'CLEAR_WITH_PERIODIC_RAIN_LATER';
  /**
   * Clear with periodic snow. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_CLEAR_WITH_PERIODIC_SNOW = 'CLEAR_WITH_PERIODIC_SNOW';
  /**
   * Clear with periodic snow and rain, with snow as the main constituent. This
   * value is only returned for locations in Japan and South Korea.
   */
  public const TYPE_CLEAR_WITH_PERIODIC_SNOW_AND_RAIN_SNOW_AS_MAIN_CONSTITUENT = 'CLEAR_WITH_PERIODIC_SNOW_AND_RAIN_SNOW_AS_MAIN_CONSTITUENT';
  /**
   * Clear with periodic snow later. This value is only returned for locations
   * in Japan and South Korea.
   */
  public const TYPE_CLEAR_WITH_PERIODIC_SNOW_LATER = 'CLEAR_WITH_PERIODIC_SNOW_LATER';
  /**
   * Clear with rain after midnight. This value is only returned for locations
   * in Japan and South Korea.
   */
  public const TYPE_CLEAR_WITH_RAIN_AFTER_MIDNIGHT = 'CLEAR_WITH_RAIN_AFTER_MIDNIGHT';
  /**
   * Clear with rain in the night. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_CLEAR_WITH_RAIN_IN_THE_NIGHT = 'CLEAR_WITH_RAIN_IN_THE_NIGHT';
  /**
   * Clear with rain later. This value is only returned for locations in Japan
   * and South Korea.
   */
  public const TYPE_CLEAR_WITH_RAIN_LATER = 'CLEAR_WITH_RAIN_LATER';
  /**
   * Clear with snow along the mountains. This value is only returned for
   * locations in Japan and South Korea.
   */
  public const TYPE_CLEAR_WITH_SNOW_ALONG_THE_MOUNTAINS = 'CLEAR_WITH_SNOW_ALONG_THE_MOUNTAINS';
  /**
   * Clear with snow later. This value is only returned for locations in Japan
   * and South Korea.
   */
  public const TYPE_CLEAR_WITH_SNOW_LATER = 'CLEAR_WITH_SNOW_LATER';
  /**
   * Clear with thunderstorms along the mountains. This value is only returned
   * for locations in Japan and South Korea.
   */
  public const TYPE_CLEAR_WITH_THUNDERSTORMS_ALONG_THE_MOUNTAINS = 'CLEAR_WITH_THUNDERSTORMS_ALONG_THE_MOUNTAINS';
  /**
   * Clear with thunderstorms in the afternoon. This value is only returned for
   * locations in Japan and South Korea.
   */
  public const TYPE_CLEAR_WITH_THUNDERSTORMS_IN_THE_AFTERNOON = 'CLEAR_WITH_THUNDERSTORMS_IN_THE_AFTERNOON';
  /**
   * Cloudy but clear later. This value is only returned for locations in Japan
   * and South Korea.
   */
  public const TYPE_CLOUDY_BUT_CLEAR_LATER = 'CLOUDY_BUT_CLEAR_LATER';
  /**
   * Cloudy but later turning to rain and snow, with rain as the main
   * constituent. This value is only returned for locations in Japan and South
   * Korea.
   */
  public const TYPE_CLOUDY_BUT_LATER_TURNING_TO_RAIN_AND_SNOW_MAIN_CONSTITUENT_RAIN = 'CLOUDY_BUT_LATER_TURNING_TO_RAIN_AND_SNOW_MAIN_CONSTITUENT_RAIN';
  /**
   * Cloudy but later turning to snow and rain, with snow as the main
   * constituent. This value is only returned for locations in Japan and South
   * Korea.
   */
  public const TYPE_CLOUDY_BUT_LATER_TURNING_TO_SNOW_AND_RAIN_MAIN_CONSTITUENT_SNOW = 'CLOUDY_BUT_LATER_TURNING_TO_SNOW_AND_RAIN_MAIN_CONSTITUENT_SNOW';
  /**
   * Cloudy but periodically clear later. This value is only returned for
   * locations in Japan and South Korea.
   */
  public const TYPE_CLOUDY_BUT_PERIODICALLY_CLEAR_LATER = 'CLOUDY_BUT_PERIODICALLY_CLEAR_LATER';
  /**
   * Cloudy but thunderstorms later. This value is only returned for locations
   * in Japan and South Korea.
   */
  public const TYPE_CLOUDY_BUT_THUNDERSTORMS_LATER = 'CLOUDY_BUT_THUNDERSTORMS_LATER';
  /**
   * Cloudy morning with brief rain. This value is only returned for locations
   * in Japan and South Korea.
   */
  public const TYPE_CLOUDY_MORNING_WITH_BRIEF_RAIN = 'CLOUDY_MORNING_WITH_BRIEF_RAIN';
  /**
   * Cloudy periodically clear. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_CLOUDY_PERIODICALLY_CLEAR = 'CLOUDY_PERIODICALLY_CLEAR';
  /**
   * Cloudy, with snow in the evening. This value is only returned for locations
   * in Japan and South Korea.
   */
  public const TYPE_CLOUDY_SNOWING_IN_THE_EVENING = 'CLOUDY_SNOWING_IN_THE_EVENING';
  /**
   * Cloudy, with snow at night. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_CLOUDY_SNOWING_IN_THE_NIGHT = 'CLOUDY_SNOWING_IN_THE_NIGHT';
  /**
   * Cloudy with brief rain. This value is only returned for locations in Japan
   * and South Korea.
   */
  public const TYPE_CLOUDY_WITH_BRIEF_RAIN = 'CLOUDY_WITH_BRIEF_RAIN';
  /**
   * Cloudy with brief rain and snow, with rain as the main constituent. This
   * value is only returned for locations in Japan and South Korea.
   */
  public const TYPE_CLOUDY_WITH_BRIEF_RAIN_AND_SNOW_RAIN_AS_MAIN_CONSTITUENT = 'CLOUDY_WITH_BRIEF_RAIN_AND_SNOW_RAIN_AS_MAIN_CONSTITUENT';
  /**
   * Cloudy with brief rain later. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_CLOUDY_WITH_BRIEF_RAIN_LATER = 'CLOUDY_WITH_BRIEF_RAIN_LATER';
  /**
   * Cloudy with brief snow. This value is only returned for locations in Japan
   * and South Korea.
   */
  public const TYPE_CLOUDY_WITH_BRIEF_SNOW = 'CLOUDY_WITH_BRIEF_SNOW';
  /**
   * Cloudy with brief snow and rain, with snow as the main constituent. This
   * value is only returned for locations in Japan and South Korea.
   */
  public const TYPE_CLOUDY_WITH_BRIEF_SNOW_AND_RAIN_SNOW_AS_MAIN_CONSTITUENT = 'CLOUDY_WITH_BRIEF_SNOW_AND_RAIN_SNOW_AS_MAIN_CONSTITUENT';
  /**
   * Cloudy with brief snow later. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_CLOUDY_WITH_BRIEF_SNOW_LATER = 'CLOUDY_WITH_BRIEF_SNOW_LATER';
  /**
   * Cloudy with brief thunderstorm. This value is only returned for locations
   * in Japan and South Korea.
   */
  public const TYPE_CLOUDY_WITH_BRIEF_THUNDERSTORM = 'CLOUDY_WITH_BRIEF_THUNDERSTORM';
  /**
   * Cloudy with fog on the ocean and at the seashore. This value is only
   * returned for locations in Japan and South Korea.
   */
  public const TYPE_CLOUDY_WITH_FOG_ON_THE_OCEAN_AND_AT_THE_SEASHORE = 'CLOUDY_WITH_FOG_ON_THE_OCEAN_AND_AT_THE_SEASHORE';
  /**
   * Cloudy with periodic rain. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_CLOUDY_WITH_PERIODIC_RAIN = 'CLOUDY_WITH_PERIODIC_RAIN';
  /**
   * Cloudy with periodic rain accompanied by thunder. This value is only
   * returned for locations in Japan and South Korea.
   */
  public const TYPE_CLOUDY_WITH_PERIODIC_RAIN_ACCOMPANIED_BY_THUNDER = 'CLOUDY_WITH_PERIODIC_RAIN_ACCOMPANIED_BY_THUNDER';
  /**
   * Cloudy with periodic rain and snow, with rain as the main constituent. This
   * value is only returned for locations in Japan and South Korea.
   */
  public const TYPE_CLOUDY_WITH_PERIODIC_RAIN_AND_SNOW_RAIN_AS_MAIN_CONSTITUENT = 'CLOUDY_WITH_PERIODIC_RAIN_AND_SNOW_RAIN_AS_MAIN_CONSTITUENT';
  /**
   * Cloudy with periodic rain later. This value is only returned for locations
   * in Japan and South Korea.
   */
  public const TYPE_CLOUDY_WITH_PERIODIC_RAIN_LATER = 'CLOUDY_WITH_PERIODIC_RAIN_LATER';
  /**
   * Cloudy with periodic snow. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_CLOUDY_WITH_PERIODIC_SNOW = 'CLOUDY_WITH_PERIODIC_SNOW';
  /**
   * Cloudy with periodic snow accompanied by thunder. This value is only
   * returned for locations in Japan and South Korea.
   */
  public const TYPE_CLOUDY_WITH_PERIODIC_SNOW_ACCOMPANIED_BY_THUNDER = 'CLOUDY_WITH_PERIODIC_SNOW_ACCOMPANIED_BY_THUNDER';
  /**
   * Cloudy with periodic snow and rain, with snow as the main constituent. This
   * value is only returned for locations in Japan and South Korea.
   */
  public const TYPE_CLOUDY_WITH_PERIODIC_SNOW_AND_RAIN_SNOW_AS_MAIN_CONSTITUENT = 'CLOUDY_WITH_PERIODIC_SNOW_AND_RAIN_SNOW_AS_MAIN_CONSTITUENT';
  /**
   * Cloudy with periodic snow later. This value is only returned for locations
   * in Japan and South Korea.
   */
  public const TYPE_CLOUDY_WITH_PERIODIC_SNOW_LATER = 'CLOUDY_WITH_PERIODIC_SNOW_LATER';
  /**
   * Cloudy with rain after midnight. This value is only returned for locations
   * in Japan and South Korea.
   */
  public const TYPE_CLOUDY_WITH_RAIN_AFTER_MIDNIGHT = 'CLOUDY_WITH_RAIN_AFTER_MIDNIGHT';
  /**
   * Cloudy with rain from about noon. This value is only returned for locations
   * in Japan and South Korea.
   */
  public const TYPE_CLOUDY_WITH_RAIN_FROM_ABOUT_NOON = 'CLOUDY_WITH_RAIN_FROM_ABOUT_NOON';
  /**
   * Cloudy with rain from evening. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_CLOUDY_WITH_RAIN_FROM_EVENING = 'CLOUDY_WITH_RAIN_FROM_EVENING';
  /**
   * Cloudy with rain later. This value is only returned for locations in Japan
   * and South Korea.
   */
  public const TYPE_CLOUDY_WITH_RAIN_LATER = 'CLOUDY_WITH_RAIN_LATER';
  /**
   * Cloudy with snow from around noon. This value is only returned for
   * locations in Japan and South Korea.
   */
  public const TYPE_CLOUDY_WITH_SNOW_FROM_AROUND_NOON = 'CLOUDY_WITH_SNOW_FROM_AROUND_NOON';
  /**
   * Cloudy with snow later. This value is only returned for locations in Japan
   * and South Korea.
   */
  public const TYPE_CLOUDY_WITH_SNOW_LATER = 'CLOUDY_WITH_SNOW_LATER';
  /**
   * Fog. This value is only returned for locations in Japan and South Korea.
   */
  public const TYPE_FOG = 'FOG';
  /**
   * Rain-snow mix, later becoming clear, with rain as the main constituent.
   * This value is only returned for locations in Japan and South Korea.
   */
  public const TYPE_RAINSNOW_MIX_LATER_BECOMING_CLEAR_RAIN_AS_MAIN = 'RAINSNOW_MIX_LATER_BECOMING_CLEAR_RAIN_AS_MAIN';
  /**
   * Rain-snow mix, with rain as the main constituent. This value is only
   * returned for locations in Japan and South Korea.
   */
  public const TYPE_RAINSNOW_MIX_RAIN_AS_MAIN = 'RAINSNOW_MIX_RAIN_AS_MAIN';
  /**
   * Rainy but periodically clear. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_RAINY_BUT_PERIODICALLY_CLEAR = 'RAINY_BUT_PERIODICALLY_CLEAR';
  /**
   * Rain accompanied by lightning. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_RAIN_ACCOMPANIED_BY_LIGHTNING = 'RAIN_ACCOMPANIED_BY_LIGHTNING';
  /**
   * Rain accompanied by windstorm. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_RAIN_ACCOMPANIED_BY_WINDSTORM = 'RAIN_ACCOMPANIED_BY_WINDSTORM';
  /**
   * Rain, clearing at night. This value is only returned for locations in Japan
   * and South Korea.
   */
  public const TYPE_RAIN_CLEAR_AT_NIGHT = 'RAIN_CLEAR_AT_NIGHT';
  /**
   * Rain, clearing from around evening. This value is only returned for
   * locations in Japan and South Korea.
   */
  public const TYPE_RAIN_CLEAR_FROM_AROUND_EVENING = 'RAIN_CLEAR_FROM_AROUND_EVENING';
  /**
   * Rain, clearing from around noon. This value is only returned for locations
   * in Japan and South Korea.
   */
  public const TYPE_RAIN_CLEAR_FROM_AROUND_NOON = 'RAIN_CLEAR_FROM_AROUND_NOON';
  /**
   * Rain, later becoming clear. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_RAIN_LATER_BECOMING_CLEAR = 'RAIN_LATER_BECOMING_CLEAR';
  /**
   * Rain, later becoming cloudy. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_RAIN_LATER_BECOMING_CLOUDY = 'RAIN_LATER_BECOMING_CLOUDY';
  /**
   * Rain, later becoming snow. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_RAIN_LATER_BECOMING_SNOW = 'RAIN_LATER_BECOMING_SNOW';
  /**
   * Rain, later with periodic snow. This value is only returned for locations
   * in Japan and South Korea.
   */
  public const TYPE_RAIN_LATER_WITH_PERIODIC_SNOW = 'RAIN_LATER_WITH_PERIODIC_SNOW';
  /**
   * Rain and snow at night. This value is only returned for locations in Japan
   * and South Korea.
   */
  public const TYPE_RAIN_SNOW_AT_NIGHT = 'RAIN_SNOW_AT_NIGHT';
  /**
   * Rain and snow in the evening. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_RAIN_SNOW_IN_THE_EVENING = 'RAIN_SNOW_IN_THE_EVENING';
  /**
   * Rain, temporarily becoming sleet. This value is only returned for locations
   * in Japan and South Korea.
   */
  public const TYPE_RAIN_TEMPORARILY_BECOMING_SLEET = 'RAIN_TEMPORARILY_BECOMING_SLEET';
  /**
   * Rain that periodically stops. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_RAIN_THAT_PERIODICALLY_STOPS = 'RAIN_THAT_PERIODICALLY_STOPS';
  /**
   * Rain with brief snow. This value is only returned for locations in Japan
   * and South Korea.
   */
  public const TYPE_RAIN_WITH_BRIEF_SNOW = 'RAIN_WITH_BRIEF_SNOW';
  /**
   * Rain with periodic snow. This value is only returned for locations in Japan
   * and South Korea.
   */
  public const TYPE_RAIN_WITH_PERIODIC_SNOW = 'RAIN_WITH_PERIODIC_SNOW';
  /**
   * Snow-rain mix, later becoming clear, with snow as the main constituent.
   * This value is only returned for locations in Japan and South Korea.
   */
  public const TYPE_SNOWRAIN_MIX_LATER_BECOMING_CLEAR_SNOW_AS_MAIN = 'SNOWRAIN_MIX_LATER_BECOMING_CLEAR_SNOW_AS_MAIN';
  /**
   * Snow-rain mix, later becoming cloudy, with snow as the main constituent.
   * This value is only returned for locations in Japan and South Korea.
   */
  public const TYPE_SNOWRAIN_MIX_LATER_BECOMING_CLOUDY_SNOW_AS_MAIN = 'SNOWRAIN_MIX_LATER_BECOMING_CLOUDY_SNOW_AS_MAIN';
  /**
   * Snow-rain mix, with snow as the main constituent. This value is only
   * returned for locations in Japan and South Korea.
   */
  public const TYPE_SNOWRAIN_MIX_SNOW_AS_MAIN = 'SNOWRAIN_MIX_SNOW_AS_MAIN';
  /**
   * Snow accompanied by lightning. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_SNOW_ACCOMPANIED_BY_LIGHTNING = 'SNOW_ACCOMPANIED_BY_LIGHTNING';
  /**
   * Snow, becoming sleet. This value is only returned for locations in Japan
   * and South Korea.
   */
  public const TYPE_SNOW_BECOMING_SLEET = 'SNOW_BECOMING_SLEET';
  /**
   * Snow, later clearing. This value is only returned for locations in Japan
   * and South Korea.
   */
  public const TYPE_SNOW_LATER_CLEAR = 'SNOW_LATER_CLEAR';
  /**
   * Snow, later becoming cloudy. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_SNOW_LATER_CLOUDY = 'SNOW_LATER_CLOUDY';
  /**
   * Snow, later becoming rain. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_SNOW_LATER_RAIN = 'SNOW_LATER_RAIN';
  /**
   * Snow, periodically clearing. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_SNOW_PERIODICALLY_CLEAR = 'SNOW_PERIODICALLY_CLEAR';
  /**
   * Snow that periodically stops. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_SNOW_THAT_PERIODICALLY_STOPS = 'SNOW_THAT_PERIODICALLY_STOPS';
  /**
   * Snow turning to rain around noon. This value is only returned for locations
   * in Japan and South Korea.
   */
  public const TYPE_SNOW_TURNING_TO_RAIN_AROUND_NOON = 'SNOW_TURNING_TO_RAIN_AROUND_NOON';
  /**
   * Snow turning to rain in the evening. This value is only returned for
   * locations in Japan and South Korea.
   */
  public const TYPE_SNOW_TURNING_TO_RAIN_IN_THE_EVENING = 'SNOW_TURNING_TO_RAIN_IN_THE_EVENING';
  /**
   * Snow turning to rain at night. This value is only returned for locations in
   * Japan and South Korea.
   */
  public const TYPE_SNOW_TURNING_TO_RAIN_IN_THE_NIGHT = 'SNOW_TURNING_TO_RAIN_IN_THE_NIGHT';
  /**
   * Snow with brief rain. This value is only returned for locations in Japan
   * and South Korea.
   */
  public const TYPE_SNOW_WITH_BRIEF_RAIN = 'SNOW_WITH_BRIEF_RAIN';
  /**
   * Snow with brief sleet. This value is only returned for locations in Japan
   * and South Korea.
   */
  public const TYPE_SNOW_WITH_BRIEF_SLEET = 'SNOW_WITH_BRIEF_SLEET';
  /**
   * Snow with periodic rain. This value is only returned for locations in Japan
   * and South Korea.
   */
  public const TYPE_SNOW_WITH_PERIODIC_RAIN = 'SNOW_WITH_PERIODIC_RAIN';
  /**
   * Very hot. This value is only returned for locations in Japan and South
   * Korea.
   */
  public const TYPE_VERY_HOT = 'VERY_HOT';
  /**
   * Sleet. This value is only returned for locations in Japan and South Korea.
   */
  public const TYPE_SLEET = 'SLEET';
  /**
   * Heavy rain to rainstorm. This value is only returned for locations in Japan
   * and South Korea.
   */
  public const TYPE_HEAVY_RAIN_TO_RAINSTORM = 'HEAVY_RAIN_TO_RAINSTORM';
  protected $descriptionType = LocalizedText::class;
  protected $descriptionDataType = '';
  /**
   * The base URI for the icon not including the file type extension. To display
   * the icon, append a theme if desired and the file type extension (`.png` or
   * `.svg`) to this URI. By default, the icon is light themed, but `_dark` can
   * be appended for dark mode. For example:
   * "https://maps.gstatic.com/weather/v1/dust.svg" or
   * "https://maps.gstatic.com/weather/v1/dust_dark.svg", where `icon_base_uri`
   * is "https://maps.gstatic.com/weather/v1/dust". **Note:** For weather
   * condition types returned only in Japan and South Korea, `icon_base_uri`
   * returns the `not_available` icon URI.
   *
   * @var string
   */
  public $iconBaseUri;
  /**
   * The type of weather condition.
   *
   * @var string
   */
  public $type;

  /**
   * The textual description for this weather condition (localized).
   *
   * @param LocalizedText $description
   */
  public function setDescription(LocalizedText $description)
  {
    $this->description = $description;
  }
  /**
   * @return LocalizedText
   */
  public function getDescription()
  {
    return $this->description;
  }
  /**
   * The base URI for the icon not including the file type extension. To display
   * the icon, append a theme if desired and the file type extension (`.png` or
   * `.svg`) to this URI. By default, the icon is light themed, but `_dark` can
   * be appended for dark mode. For example:
   * "https://maps.gstatic.com/weather/v1/dust.svg" or
   * "https://maps.gstatic.com/weather/v1/dust_dark.svg", where `icon_base_uri`
   * is "https://maps.gstatic.com/weather/v1/dust". **Note:** For weather
   * condition types returned only in Japan and South Korea, `icon_base_uri`
   * returns the `not_available` icon URI.
   *
   * @param string $iconBaseUri
   */
  public function setIconBaseUri($iconBaseUri)
  {
    $this->iconBaseUri = $iconBaseUri;
  }
  /**
   * @return string
   */
  public function getIconBaseUri()
  {
    return $this->iconBaseUri;
  }
  /**
   * The type of weather condition.
   *
   * Accepted values: TYPE_UNSPECIFIED, CLEAR, MOSTLY_CLEAR, PARTLY_CLOUDY,
   * MOSTLY_CLOUDY, CLOUDY, WINDY, WIND_AND_RAIN, LIGHT_RAIN_SHOWERS,
   * CHANCE_OF_SHOWERS, SCATTERED_SHOWERS, RAIN_SHOWERS, HEAVY_RAIN_SHOWERS,
   * LIGHT_TO_MODERATE_RAIN, MODERATE_TO_HEAVY_RAIN, RAIN, LIGHT_RAIN,
   * HEAVY_RAIN, RAIN_PERIODICALLY_HEAVY, LIGHT_SNOW_SHOWERS,
   * CHANCE_OF_SNOW_SHOWERS, SCATTERED_SNOW_SHOWERS, SNOW_SHOWERS,
   * HEAVY_SNOW_SHOWERS, LIGHT_TO_MODERATE_SNOW, MODERATE_TO_HEAVY_SNOW, SNOW,
   * LIGHT_SNOW, HEAVY_SNOW, SNOWSTORM, SNOW_PERIODICALLY_HEAVY,
   * HEAVY_SNOW_STORM, BLOWING_SNOW, RAIN_AND_SNOW, HAIL, HAIL_SHOWERS,
   * THUNDERSTORM, THUNDERSHOWER, LIGHT_THUNDERSTORM_RAIN,
   * SCATTERED_THUNDERSTORMS, HEAVY_THUNDERSTORM,
   * CLEAR_AFTER_FOG_IN_THE_MORNING, CLEAR_BUT_LATER_TURNING_CLOUDY,
   * CLEAR_BUT_LATER_TURNING_TO_RAIN_AND_SNOW_MAIN_CONSTITUENT_RAIN,
   * CLEAR_BUT_LATER_TURNING_TO_SNOW_AND_RAIN_MAIN_CONSTITUENT_SNOW,
   * CLEAR_BUT_THUNDERSTORMS_LATER,
   * CLEAR_IN_THE_MORNING_BUT_CLOUDY_IN_THE_EVENING,
   * CLEAR_IN_THE_MORNING_WITH_BRIEF_RAIN_IN_THE_EVENING,
   * CLEAR_MORNING_WITH_BRIEF_RAIN, CLEAR_WITH_BRIEF_RAIN,
   * CLEAR_WITH_BRIEF_RAIN_AND_SNOW_RAIN_AS_MAIN_CONSTITUENT,
   * CLEAR_WITH_BRIEF_RAIN_LATER, CLEAR_WITH_BRIEF_SNOW,
   * CLEAR_WITH_BRIEF_SNOW_AND_RAIN_SNOW_AS_MAIN_CONSTITUENT,
   * CLEAR_WITH_BRIEF_SNOW_LATER, CLEAR_WITH_PERIODIC_CLOUDS_LATER,
   * CLEAR_WITH_PERIODIC_RAIN, CLEAR_WITH_PERIODIC_RAIN_ACCOMPANIED_BY_THUNDER,
   * CLEAR_WITH_PERIODIC_RAIN_AND_SNOW_RAIN_AS_MAIN_CONSTITUENT,
   * CLEAR_WITH_PERIODIC_RAIN_LATER, CLEAR_WITH_PERIODIC_SNOW,
   * CLEAR_WITH_PERIODIC_SNOW_AND_RAIN_SNOW_AS_MAIN_CONSTITUENT,
   * CLEAR_WITH_PERIODIC_SNOW_LATER, CLEAR_WITH_RAIN_AFTER_MIDNIGHT,
   * CLEAR_WITH_RAIN_IN_THE_NIGHT, CLEAR_WITH_RAIN_LATER,
   * CLEAR_WITH_SNOW_ALONG_THE_MOUNTAINS, CLEAR_WITH_SNOW_LATER,
   * CLEAR_WITH_THUNDERSTORMS_ALONG_THE_MOUNTAINS,
   * CLEAR_WITH_THUNDERSTORMS_IN_THE_AFTERNOON, CLOUDY_BUT_CLEAR_LATER,
   * CLOUDY_BUT_LATER_TURNING_TO_RAIN_AND_SNOW_MAIN_CONSTITUENT_RAIN,
   * CLOUDY_BUT_LATER_TURNING_TO_SNOW_AND_RAIN_MAIN_CONSTITUENT_SNOW,
   * CLOUDY_BUT_PERIODICALLY_CLEAR_LATER, CLOUDY_BUT_THUNDERSTORMS_LATER,
   * CLOUDY_MORNING_WITH_BRIEF_RAIN, CLOUDY_PERIODICALLY_CLEAR,
   * CLOUDY_SNOWING_IN_THE_EVENING, CLOUDY_SNOWING_IN_THE_NIGHT,
   * CLOUDY_WITH_BRIEF_RAIN,
   * CLOUDY_WITH_BRIEF_RAIN_AND_SNOW_RAIN_AS_MAIN_CONSTITUENT,
   * CLOUDY_WITH_BRIEF_RAIN_LATER, CLOUDY_WITH_BRIEF_SNOW,
   * CLOUDY_WITH_BRIEF_SNOW_AND_RAIN_SNOW_AS_MAIN_CONSTITUENT,
   * CLOUDY_WITH_BRIEF_SNOW_LATER, CLOUDY_WITH_BRIEF_THUNDERSTORM,
   * CLOUDY_WITH_FOG_ON_THE_OCEAN_AND_AT_THE_SEASHORE,
   * CLOUDY_WITH_PERIODIC_RAIN,
   * CLOUDY_WITH_PERIODIC_RAIN_ACCOMPANIED_BY_THUNDER,
   * CLOUDY_WITH_PERIODIC_RAIN_AND_SNOW_RAIN_AS_MAIN_CONSTITUENT,
   * CLOUDY_WITH_PERIODIC_RAIN_LATER, CLOUDY_WITH_PERIODIC_SNOW,
   * CLOUDY_WITH_PERIODIC_SNOW_ACCOMPANIED_BY_THUNDER,
   * CLOUDY_WITH_PERIODIC_SNOW_AND_RAIN_SNOW_AS_MAIN_CONSTITUENT,
   * CLOUDY_WITH_PERIODIC_SNOW_LATER, CLOUDY_WITH_RAIN_AFTER_MIDNIGHT,
   * CLOUDY_WITH_RAIN_FROM_ABOUT_NOON, CLOUDY_WITH_RAIN_FROM_EVENING,
   * CLOUDY_WITH_RAIN_LATER, CLOUDY_WITH_SNOW_FROM_AROUND_NOON,
   * CLOUDY_WITH_SNOW_LATER, FOG,
   * RAINSNOW_MIX_LATER_BECOMING_CLEAR_RAIN_AS_MAIN, RAINSNOW_MIX_RAIN_AS_MAIN,
   * RAINY_BUT_PERIODICALLY_CLEAR, RAIN_ACCOMPANIED_BY_LIGHTNING,
   * RAIN_ACCOMPANIED_BY_WINDSTORM, RAIN_CLEAR_AT_NIGHT,
   * RAIN_CLEAR_FROM_AROUND_EVENING, RAIN_CLEAR_FROM_AROUND_NOON,
   * RAIN_LATER_BECOMING_CLEAR, RAIN_LATER_BECOMING_CLOUDY,
   * RAIN_LATER_BECOMING_SNOW, RAIN_LATER_WITH_PERIODIC_SNOW,
   * RAIN_SNOW_AT_NIGHT, RAIN_SNOW_IN_THE_EVENING,
   * RAIN_TEMPORARILY_BECOMING_SLEET, RAIN_THAT_PERIODICALLY_STOPS,
   * RAIN_WITH_BRIEF_SNOW, RAIN_WITH_PERIODIC_SNOW,
   * SNOWRAIN_MIX_LATER_BECOMING_CLEAR_SNOW_AS_MAIN,
   * SNOWRAIN_MIX_LATER_BECOMING_CLOUDY_SNOW_AS_MAIN, SNOWRAIN_MIX_SNOW_AS_MAIN,
   * SNOW_ACCOMPANIED_BY_LIGHTNING, SNOW_BECOMING_SLEET, SNOW_LATER_CLEAR,
   * SNOW_LATER_CLOUDY, SNOW_LATER_RAIN, SNOW_PERIODICALLY_CLEAR,
   * SNOW_THAT_PERIODICALLY_STOPS, SNOW_TURNING_TO_RAIN_AROUND_NOON,
   * SNOW_TURNING_TO_RAIN_IN_THE_EVENING, SNOW_TURNING_TO_RAIN_IN_THE_NIGHT,
   * SNOW_WITH_BRIEF_RAIN, SNOW_WITH_BRIEF_SLEET, SNOW_WITH_PERIODIC_RAIN,
   * VERY_HOT, SLEET, HEAVY_RAIN_TO_RAINSTORM
   *
   * @param self::TYPE_* $type
   */
  public function setType($type)
  {
    $this->type = $type;
  }
  /**
   * @return self::TYPE_*
   */
  public function getType()
  {
    return $this->type;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(WeatherCondition::class, 'Google_Service_Weather_WeatherCondition');
