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

namespace Google\Service\GoogleHealthAPI;

class Exercise extends \Google\Collection
{
  /**
   * Exercise type is unspecified.
   */
  public const EXERCISE_TYPE_EXERCISE_TYPE_UNSPECIFIED = 'EXERCISE_TYPE_UNSPECIFIED';
  /**
   * General physical activity type.
   */
  public const EXERCISE_TYPE_ACTIVITY = 'ACTIVITY';
  /**
   * Aerobatics type.
   */
  public const EXERCISE_TYPE_AEROBATICS = 'AEROBATICS';
  /**
   * Aerobic workout type.
   */
  public const EXERCISE_TYPE_AEROBIC_WORKOUT = 'AEROBIC_WORKOUT';
  /**
   * Afrobeats type.
   */
  public const EXERCISE_TYPE_AFROBEATS = 'AFROBEATS';
  /**
   * Aikido type.
   */
  public const EXERCISE_TYPE_AIKIDO = 'AIKIDO';
  /**
   * Aquathlon type.
   */
  public const EXERCISE_TYPE_AQUATHLON = 'AQUATHLON';
  /**
   * Aqua cycling type.
   */
  public const EXERCISE_TYPE_AQUA_CYCLING = 'AQUA_CYCLING';
  /**
   * Archery type.
   */
  public const EXERCISE_TYPE_ARCHERY = 'ARCHERY';
  /**
   * Assault bike type.
   */
  public const EXERCISE_TYPE_ASSAULT_BIKE = 'ASSAULT_BIKE';
  /**
   * ATV riding type.
   */
  public const EXERCISE_TYPE_ATV_RIDING = 'ATV_RIDING';
  /**
   * Axe throwing type.
   */
  public const EXERCISE_TYPE_AXE_THROWING = 'AXE_THROWING';
  /**
   * Baby carrying type.
   */
  public const EXERCISE_TYPE_BABY_CARRYING = 'BABY_CARRYING';
  /**
   * Bachata type.
   */
  public const EXERCISE_TYPE_BACHATA = 'BACHATA';
  /**
   * Backcountry skiing type.
   */
  public const EXERCISE_TYPE_BACKCOUNTRY_SKIING = 'BACKCOUNTRY_SKIING';
  /**
   * Backpacking type.
   */
  public const EXERCISE_TYPE_BACKPACKING = 'BACKPACKING';
  /**
   * Badminton type.
   */
  public const EXERCISE_TYPE_BADMINTON = 'BADMINTON';
  /**
   * Ballet type.
   */
  public const EXERCISE_TYPE_BALLET = 'BALLET';
  /**
   * Ballroom dance type.
   */
  public const EXERCISE_TYPE_BALLROOM_DANCE = 'BALLROOM_DANCE';
  /**
   * Barre3 type.
   */
  public const EXERCISE_TYPE_BARRE3 = 'BARRE3';
  /**
   * Barre class type.
   */
  public const EXERCISE_TYPE_BARRE_CLASS = 'BARRE_CLASS';
  /**
   * Barry's type.
   */
  public const EXERCISE_TYPE_BARRYS = 'BARRYS';
  /**
   * Baseball type.
   */
  public const EXERCISE_TYPE_BASEBALL = 'BASEBALL';
  /**
   * Basketball type.
   */
  public const EXERCISE_TYPE_BASKETBALL = 'BASKETBALL';
  /**
   * Battle ropes type.
   */
  public const EXERCISE_TYPE_BATTLE_ROPES = 'BATTLE_ROPES';
  /**
   * Belly dance type.
   */
  public const EXERCISE_TYPE_BELLY_DANCE = 'BELLY_DANCE';
  /**
   * Bhangra type.
   */
  public const EXERCISE_TYPE_BHANGRA = 'BHANGRA';
  /**
   * Biathlon type.
   */
  public const EXERCISE_TYPE_BIATHLON = 'BIATHLON';
  /**
   * Bikepacking type.
   */
  public const EXERCISE_TYPE_BIKEPACKING = 'BIKEPACKING';
  /**
   * Biking type.
   */
  public const EXERCISE_TYPE_BIKING = 'BIKING';
  /**
   * Billiards type.
   */
  public const EXERCISE_TYPE_BILLIARDS = 'BILLIARDS';
  /**
   * Blind football type.
   */
  public const EXERCISE_TYPE_BLIND_FOOTBALL = 'BLIND_FOOTBALL';
  /**
   * BMX type.
   */
  public const EXERCISE_TYPE_BMX = 'BMX';
  /**
   * Bobsleigh type.
   */
  public const EXERCISE_TYPE_BOBSLEIGH = 'BOBSLEIGH';
  /**
   * Bocce ball type.
   */
  public const EXERCISE_TYPE_BOCCE_BALL = 'BOCCE_BALL';
  /**
   * Bodyboarding type.
   */
  public const EXERCISE_TYPE_BODYBOARDING = 'BODYBOARDING';
  /**
   * Body Fit Training type.
   */
  public const EXERCISE_TYPE_BODY_FIT_TRAINING = 'BODY_FIT_TRAINING';
  /**
   * Body weight type.
   */
  public const EXERCISE_TYPE_BODY_WEIGHT = 'BODY_WEIGHT';
  /**
   * Bollywood dance type.
   */
  public const EXERCISE_TYPE_BOLLYWOOD_DANCE = 'BOLLYWOOD_DANCE';
  /**
   * BollyX type.
   */
  public const EXERCISE_TYPE_BOLLYX = 'BOLLYX';
  /**
   * Bootcamp type.
   */
  public const EXERCISE_TYPE_BOOTCAMP = 'BOOTCAMP';
  /**
   * Bouldering type.
   */
  public const EXERCISE_TYPE_BOULDERING = 'BOULDERING';
  /**
   * Boules type.
   */
  public const EXERCISE_TYPE_BOULES = 'BOULES';
  /**
   * Bowling type.
   */
  public const EXERCISE_TYPE_BOWLING = 'BOWLING';
  /**
   * Boxing type.
   */
  public const EXERCISE_TYPE_BOXING = 'BOXING';
  /**
   * Breakdancing type.
   */
  public const EXERCISE_TYPE_BREAKDANCING = 'BREAKDANCING';
  /**
   * Calisthenics type.
   */
  public const EXERCISE_TYPE_CALISTHENICS = 'CALISTHENICS';
  /**
   * Camogie type.
   */
  public const EXERCISE_TYPE_CAMOGIE = 'CAMOGIE';
  /**
   * Canicross type.
   */
  public const EXERCISE_TYPE_CANICROSS = 'CANICROSS';
  /**
   * Canoeing type.
   */
  public const EXERCISE_TYPE_CANOEING = 'CANOEING';
  /**
   * Canoe polo type.
   */
  public const EXERCISE_TYPE_CANOE_POLO = 'CANOE_POLO';
  /**
   * Canyoning type.
   */
  public const EXERCISE_TYPE_CANYONING = 'CANYONING';
  /**
   * Capoeira type.
   */
  public const EXERCISE_TYPE_CAPOEIRA = 'CAPOEIRA';
  /**
   * Cardio kickboxing type.
   */
  public const EXERCISE_TYPE_CARDIO_KICKBOXING = 'CARDIO_KICKBOXING';
  /**
   * Cardio sculpt type.
   */
  public const EXERCISE_TYPE_CARDIO_SCULPT = 'CARDIO_SCULPT';
  /**
   * Cardio workout type.
   */
  public const EXERCISE_TYPE_CARDIO_WORKOUT = 'CARDIO_WORKOUT';
  /**
   * Carpentry type.
   */
  public const EXERCISE_TYPE_CARPENTRY = 'CARPENTRY';
  /**
   * Catch wrestling type.
   */
  public const EXERCISE_TYPE_CATCH_WRESTLING = 'CATCH_WRESTLING';
  /**
   * Caving type.
   */
  public const EXERCISE_TYPE_CAVING = 'CAVING';
  /**
   * Cheerleading type.
   */
  public const EXERCISE_TYPE_CHEERLEADING = 'CHEERLEADING';
  /**
   * Childcare type.
   */
  public const EXERCISE_TYPE_CHILDCARE = 'CHILDCARE';
  /**
   * Circuit training type.
   */
  public const EXERCISE_TYPE_CIRCUIT_TRAINING = 'CIRCUIT_TRAINING';
  /**
   * Cleaning type.
   */
  public const EXERCISE_TYPE_CLEANING = 'CLEANING';
  /**
   * Climbing type.
   */
  public const EXERCISE_TYPE_CLIMBING = 'CLIMBING';
  /**
   * Clogging type.
   */
  public const EXERCISE_TYPE_CLOGGING = 'CLOGGING';
  /**
   * Club Pilates type.
   */
  public const EXERCISE_TYPE_CLUB_PILATES = 'CLUB_PILATES';
  /**
   * Cold plunge type.
   */
  public const EXERCISE_TYPE_COLD_PLUNGE = 'COLD_PLUNGE';
  /**
   * Contemporary dance type.
   */
  public const EXERCISE_TYPE_CONTEMPORARY_DANCE = 'CONTEMPORARY_DANCE';
  /**
   * Contrast therapy type.
   */
  public const EXERCISE_TYPE_CONTRAST_THERAPY = 'CONTRAST_THERAPY';
  /**
   * Cooking type.
   */
  public const EXERCISE_TYPE_COOKING = 'COOKING';
  /**
   * CorePower Yoga type.
   */
  public const EXERCISE_TYPE_COREPOWER_YOGA = 'COREPOWER_YOGA';
  /**
   * Core training type.
   */
  public const EXERCISE_TYPE_CORE_TRAINING = 'CORE_TRAINING';
  /**
   * Cornhole type.
   */
  public const EXERCISE_TYPE_CORNHOLE = 'CORNHOLE';
  /**
   * Country two-step type.
   */
  public const EXERCISE_TYPE_COUNTRY_TWO_STEP = 'COUNTRY_TWO_STEP';
  /**
   * Cricket type.
   */
  public const EXERCISE_TYPE_CRICKET = 'CRICKET';
  /**
   * Croquet type.
   */
  public const EXERCISE_TYPE_CROQUET = 'CROQUET';
  /**
   * Cross country ski type.
   */
  public const EXERCISE_TYPE_CROSS_COUNTRY_SKI = 'CROSS_COUNTRY_SKI';
  /**
   * Cross training type.
   */
  public const EXERCISE_TYPE_CROSS_TRAINING = 'CROSS_TRAINING';
  /**
   * Crossfit type.
   */
  public const EXERCISE_TYPE_CROSSFIT = 'CROSSFIT';
  /**
   * Curling type.
   */
  public const EXERCISE_TYPE_CURLING = 'CURLING';
  /**
   * Cyclocross type.
   */
  public const EXERCISE_TYPE_CYCLOCROSS = 'CYCLOCROSS';
  /**
   * Dancehall dance type.
   */
  public const EXERCISE_TYPE_DANCEHALL_DANCE = 'DANCEHALL_DANCE';
  /**
   * Dance cardio fitness workout type.
   */
  public const EXERCISE_TYPE_DANCE_CARDIO = 'DANCE_CARDIO';
  /**
   * Dancing type.
   */
  public const EXERCISE_TYPE_DANCING = 'DANCING';
  /**
   * Darts type.
   */
  public const EXERCISE_TYPE_DARTS = 'DARTS';
  /**
   * Deep water soloing type.
   */
  public const EXERCISE_TYPE_DEEP_WATER_SOLOING = 'DEEP_WATER_SOLOING';
  /**
   * Disc golf type.
   */
  public const EXERCISE_TYPE_DISC_GOLF = 'DISC_GOLF';
  /**
   * Diving type.
   */
  public const EXERCISE_TYPE_DIVING = 'DIVING';
  /**
   * Dodgeball type.
   */
  public const EXERCISE_TYPE_DODGEBALL = 'DODGEBALL';
  /**
   * Dog walking type.
   */
  public const EXERCISE_TYPE_DOG_WALKING = 'DOG_WALKING';
  /**
   * Downhill or alpine skiing type.
   */
  public const EXERCISE_TYPE_DOWNHILL_SKI = 'DOWNHILL_SKI';
  /**
   * Dragon boating type.
   */
  public const EXERCISE_TYPE_DRAGON_BOATING = 'DRAGON_BOATING';
  /**
   * Driving type.
   */
  public const EXERCISE_TYPE_DRIVING = 'DRIVING';
  /**
   * Driving range type.
   */
  public const EXERCISE_TYPE_DRIVING_RANGE = 'DRIVING_RANGE';
  /**
   * Dry tooling type.
   */
  public const EXERCISE_TYPE_DRY_TOOLING = 'DRY_TOOLING';
  /**
   * Duathlon type.
   */
  public const EXERCISE_TYPE_DUATHLON = 'DUATHLON';
  /**
   * Electric bike type.
   */
  public const EXERCISE_TYPE_ELECTRIC_BIKE = 'ELECTRIC_BIKE';
  /**
   * Electric scooter type.
   */
  public const EXERCISE_TYPE_ELECTRIC_SCOOTER = 'ELECTRIC_SCOOTER';
  /**
   * Elliptical type.
   */
  public const EXERCISE_TYPE_ELLIPTICAL = 'ELLIPTICAL';
  /**
   * Equestrian sports type.
   */
  public const EXERCISE_TYPE_EQUESTRIAN_SPORTS = 'EQUESTRIAN_SPORTS';
  /**
   * eSports type.
   */
  public const EXERCISE_TYPE_ESPORTS = 'ESPORTS';
  /**
   * Exercise class type.
   */
  public const EXERCISE_TYPE_EXERCISE_CLASS = 'EXERCISE_CLASS';
  /**
   * F45 Training type.
   */
  public const EXERCISE_TYPE_F45_TRAINING = 'F45_TRAINING';
  /**
   * Fencing type.
   */
  public const EXERCISE_TYPE_FENCING = 'FENCING';
  /**
   * Field hockey type.
   */
  public const EXERCISE_TYPE_FIELD_HOCKEY = 'FIELD_HOCKEY';
  /**
   * Figure skating type.
   */
  public const EXERCISE_TYPE_FIGURE_SKATING = 'FIGURE_SKATING';
  /**
   * Fishing type.
   */
  public const EXERCISE_TYPE_FISHING = 'FISHING';
  /**
   * Fitness gaming type.
   */
  public const EXERCISE_TYPE_FITNESS_GAMING = 'FITNESS_GAMING';
  /**
   * Flag football type.
   */
  public const EXERCISE_TYPE_FLAG_FOOTBALL = 'FLAG_FOOTBALL';
  /**
   * Flamenco type.
   */
  public const EXERCISE_TYPE_FLAMENCO = 'FLAMENCO';
  /**
   * Floorball type.
   */
  public const EXERCISE_TYPE_FLOORBALL = 'FLOORBALL';
  /**
   * Foam rolling type.
   */
  public const EXERCISE_TYPE_FOAM_ROLLING = 'FOAM_ROLLING';
  /**
   * Foiling type.
   */
  public const EXERCISE_TYPE_FOILING = 'FOILING';
  /**
   * Football american type.
   */
  public const EXERCISE_TYPE_FOOTBALL_AMERICAN = 'FOOTBALL_AMERICAN';
  /**
   * Football australian type.
   */
  public const EXERCISE_TYPE_FOOTBALL_AUSTRALIAN = 'FOOTBALL_AUSTRALIAN';
  /**
   * Freediving type.
   */
  public const EXERCISE_TYPE_FREEDIVING = 'FREEDIVING';
  /**
   * Free weights type.
   */
  public const EXERCISE_TYPE_FREE_WEIGHTS = 'FREE_WEIGHTS';
  /**
   * Frisbee playing general type.
   */
  public const EXERCISE_TYPE_FRISBEE_PLAYING_GENERAL = 'FRISBEE_PLAYING_GENERAL';
  /**
   * Frontenis type.
   */
  public const EXERCISE_TYPE_FRONTENIS = 'FRONTENIS';
  /**
   * Functional strength training type.
   */
  public const EXERCISE_TYPE_FUNCTIONAL_STRENGTH_TRAINING = 'FUNCTIONAL_STRENGTH_TRAINING';
  /**
   * Futsal type.
   */
  public const EXERCISE_TYPE_FUTSAL = 'FUTSAL';
  /**
   * Gaelic football type.
   */
  public const EXERCISE_TYPE_GAELIC_FOOTBALL = 'GAELIC_FOOTBALL';
  /**
   * Gardening type.
   */
  public const EXERCISE_TYPE_GARDENING = 'GARDENING';
  /**
   * Goalball type.
   */
  public const EXERCISE_TYPE_GOALBALL = 'GOALBALL';
  /**
   * Golf type.
   */
  public const EXERCISE_TYPE_GOLF = 'GOLF';
  /**
   * Go-karting type.
   */
  public const EXERCISE_TYPE_GO_KARTING = 'GO_KARTING';
  /**
   * Gravel biking type.
   */
  public const EXERCISE_TYPE_GRAVEL_BIKING = 'GRAVEL_BIKING';
  /**
   * Grocery shopping type.
   */
  public const EXERCISE_TYPE_GROCERY_SHOPPING = 'GROCERY_SHOPPING';
  /**
   * Gymnastics type.
   */
  public const EXERCISE_TYPE_GYMNASTICS = 'GYMNASTICS';
  /**
   * Handball type.
   */
  public const EXERCISE_TYPE_HANDBALL = 'HANDBALL';
  /**
   * Hand cycling type.
   */
  public const EXERCISE_TYPE_HAND_CYCLING = 'HAND_CYCLING';
  /**
   * Heels dance type.
   */
  public const EXERCISE_TYPE_HEELS_DANCE = 'HEELS_DANCE';
  /**
   * HEMA type.
   */
  public const EXERCISE_TYPE_HEMA = 'HEMA';
  /**
   * Hiit type.
   */
  public const EXERCISE_TYPE_HIIT = 'HIIT';
  /**
   * Hiking type.
   */
  public const EXERCISE_TYPE_HIKING = 'HIKING';
  /**
   * Hip hop type.
   */
  public const EXERCISE_TYPE_HIP_HOP = 'HIP_HOP';
  /**
   * Hockey type.
   */
  public const EXERCISE_TYPE_HOCKEY = 'HOCKEY';
  /**
   * Hoeing type.
   */
  public const EXERCISE_TYPE_HOEING = 'HOEING';
  /**
   * Home improvement type.
   */
  public const EXERCISE_TYPE_HOME_IMPROVEMENT = 'HOME_IMPROVEMENT';
  /**
   * Horseback riding type.
   */
  public const EXERCISE_TYPE_HORSEBACK_RIDING = 'HORSEBACK_RIDING';
  /**
   * Horseshoes type.
   */
  public const EXERCISE_TYPE_HORSESHOES = 'HORSESHOES';
  /**
   * Household chores type.
   */
  public const EXERCISE_TYPE_HOUSEHOLD_CHORES = 'HOUSEHOLD_CHORES';
  /**
   * House dance type.
   */
  public const EXERCISE_TYPE_HOUSE_DANCE = 'HOUSE_DANCE';
  /**
   * House moving type.
   */
  public const EXERCISE_TYPE_HOUSE_MOVING = 'HOUSE_MOVING';
  /**
   * Hunting type.
   */
  public const EXERCISE_TYPE_HUNTING = 'HUNTING';
  /**
   * Hurling type.
   */
  public const EXERCISE_TYPE_HURLING = 'HURLING';
  /**
   * HYROX type.
   */
  public const EXERCISE_TYPE_HYROX = 'HYROX';
  /**
   * Ice climbing type.
   */
  public const EXERCISE_TYPE_ICE_CLIMBING = 'ICE_CLIMBING';
  /**
   * Ice skating type.
   */
  public const EXERCISE_TYPE_ICE_SKATING = 'ICE_SKATING';
  /**
   * Incline run type.
   */
  public const EXERCISE_TYPE_INCLINE_RUN = 'INCLINE_RUN';
  /**
   * Incline walk type.
   */
  public const EXERCISE_TYPE_INCLINE_WALK = 'INCLINE_WALK';
  /**
   * Indoor climbing type.
   */
  public const EXERCISE_TYPE_INDOOR_CLIMBING = 'INDOOR_CLIMBING';
  /**
   * Interval workout type.
   */
  public const EXERCISE_TYPE_INTERVAL_WORKOUT = 'INTERVAL_WORKOUT';
  /**
   * Isometric training type.
   */
  public const EXERCISE_TYPE_ISOMETRIC_TRAINING = 'ISOMETRIC_TRAINING';
  /**
   * Jazz dance type.
   */
  public const EXERCISE_TYPE_JAZZ_DANCE = 'JAZZ_DANCE';
  /**
   * Jet skiing type.
   */
  public const EXERCISE_TYPE_JET_SKIING = 'JET_SKIING';
  /**
   * Jiu jitsu type.
   */
  public const EXERCISE_TYPE_JIU_JITSU = 'JIU_JITSU';
  /**
   * Judo type.
   */
  public const EXERCISE_TYPE_JUDO = 'JUDO';
  /**
   * Jumping rope type.
   */
  public const EXERCISE_TYPE_JUMPING_ROPE = 'JUMPING_ROPE';
  /**
   * Kabaddi type.
   */
  public const EXERCISE_TYPE_KABADDI = 'KABADDI';
  /**
   * Karate type.
   */
  public const EXERCISE_TYPE_KARATE = 'KARATE';
  /**
   * Kayaking type.
   */
  public const EXERCISE_TYPE_KAYAKING = 'KAYAKING';
  /**
   * Kendo type.
   */
  public const EXERCISE_TYPE_KENDO = 'KENDO';
  /**
   * Kickboxing type.
   */
  public const EXERCISE_TYPE_KICKBOXING = 'KICKBOXING';
  /**
   * Kitesurfing type.
   */
  public const EXERCISE_TYPE_KITESURFING = 'KITESURFING';
  /**
   * Kizomba type.
   */
  public const EXERCISE_TYPE_KIZOMBA = 'KIZOMBA';
  /**
   * Kneeboarding type.
   */
  public const EXERCISE_TYPE_KNEEBOARDING = 'KNEEBOARDING';
  /**
   * Krav maga type.
   */
  public const EXERCISE_TYPE_KRAV_MAGA = 'KRAV_MAGA';
  /**
   * Krumping type.
   */
  public const EXERCISE_TYPE_KRUMPING = 'KRUMPING';
  /**
   * Kung fu type.
   */
  public const EXERCISE_TYPE_KUNG_FU = 'KUNG_FU';
  /**
   * Kyudo type.
   */
  public const EXERCISE_TYPE_KYUDO = 'KYUDO';
  /**
   * Lacrosse type.
   */
  public const EXERCISE_TYPE_LACROSSE = 'LACROSSE';
  /**
   * Latin ballroom type.
   */
  public const EXERCISE_TYPE_LATIN_BALLROOM = 'LATIN_BALLROOM';
  /**
   * Laundry type.
   */
  public const EXERCISE_TYPE_LAUNDRY = 'LAUNDRY';
  /**
   * Lawn bowling type.
   */
  public const EXERCISE_TYPE_LAWN_BOWLING = 'LAWN_BOWLING';
  /**
   * LES MILLS Body Combat type.
   */
  public const EXERCISE_TYPE_LES_MILLS_BODY_COMBAT = 'LES_MILLS_BODY_COMBAT';
  /**
   * LES MILLS The Trip type.
   */
  public const EXERCISE_TYPE_LES_MILLS_THE_TRIP = 'LES_MILLS_THE_TRIP';
  /**
   * Lethwei type.
   */
  public const EXERCISE_TYPE_LETHWEI = 'LETHWEI';
  /**
   * Line dancing type.
   */
  public const EXERCISE_TYPE_LINE_DANCING = 'LINE_DANCING';
  /**
   * Luge type.
   */
  public const EXERCISE_TYPE_LUGE = 'LUGE';
  /**
   * Lyrical dance type.
   */
  public const EXERCISE_TYPE_LYRICAL_DANCE = 'LYRICAL_DANCE';
  /**
   * Martial arts type.
   */
  public const EXERCISE_TYPE_MARTIAL_ARTS = 'MARTIAL_ARTS';
  /**
   * Mat pilates type.
   */
  public const EXERCISE_TYPE_MAT_PILATES = 'MAT_PILATES';
  /**
   * Meditate type.
   */
  public const EXERCISE_TYPE_MEDITATE = 'MEDITATE';
  /**
   * Merengue type.
   */
  public const EXERCISE_TYPE_MERENGUE = 'MERENGUE';
  /**
   * Mixed martial arts type.
   */
  public const EXERCISE_TYPE_MIXED_MARTIAL_ARTS = 'MIXED_MARTIAL_ARTS';
  /**
   * Mobility training type.
   */
  public const EXERCISE_TYPE_MOBILITY_TRAINING = 'MOBILITY_TRAINING';
  /**
   * Modern dance type.
   */
  public const EXERCISE_TYPE_MODERN_DANCE = 'MODERN_DANCE';
  /**
   * Motocross type.
   */
  public const EXERCISE_TYPE_MOTOCROSS = 'MOTOCROSS';
  /**
   * Motorcycle type.
   */
  public const EXERCISE_TYPE_MOTORCYCLE = 'MOTORCYCLE';
  /**
   * Mountaineering type.
   */
  public const EXERCISE_TYPE_MOUNTAINEERING = 'MOUNTAINEERING';
  /**
   * Mountain bike type.
   */
  public const EXERCISE_TYPE_MOUNTAIN_BIKE = 'MOUNTAIN_BIKE';
  /**
   * Mowing lawn type.
   */
  public const EXERCISE_TYPE_MOWING_LAWN = 'MOWING_LAWN';
  /**
   * Muay thai type.
   */
  public const EXERCISE_TYPE_MUAY_THAI = 'MUAY_THAI';
  /**
   * Multisport type.
   */
  public const EXERCISE_TYPE_MULTISPORT = 'MULTISPORT';
  /**
   * Musical performance type.
   */
  public const EXERCISE_TYPE_MUSICAL_PERFORMANCE = 'MUSICAL_PERFORMANCE';
  /**
   * Musical theatre dance type.
   */
  public const EXERCISE_TYPE_MUSICAL_THEATRE_DANCE = 'MUSICAL_THEATRE_DANCE';
  /**
   * Netball type.
   */
  public const EXERCISE_TYPE_NETBALL = 'NETBALL';
  /**
   * Nordic walking type.
   */
  public const EXERCISE_TYPE_NORDIC_WALKING = 'NORDIC_WALKING';
  /**
   * Obstacle course racing type.
   */
  public const EXERCISE_TYPE_OBSTACLE_COURSE_RACING = 'OBSTACLE_COURSE_RACING';
  /**
   * Olympic weightlifting type.
   */
  public const EXERCISE_TYPE_OLYMPIC_WEIGHTLIFTING = 'OLYMPIC_WEIGHTLIFTING';
  /**
   * 1Rebel type.
   */
  public const EXERCISE_TYPE_ONE_REBEL = 'ONE_REBEL';
  /**
   * Orangetheory type.
   */
  public const EXERCISE_TYPE_ORANGETHEORY = 'ORANGETHEORY';
  /**
   * Orienteering type.
   */
  public const EXERCISE_TYPE_ORIENTEERING = 'ORIENTEERING';
  /**
   * Other type.
   */
  public const EXERCISE_TYPE_OTHER = 'OTHER';
  /**
   * Outdoor bike type.
   */
  public const EXERCISE_TYPE_OUTDOOR_BIKE = 'OUTDOOR_BIKE';
  /**
   * Outdoor workout type.
   */
  public const EXERCISE_TYPE_OUTDOOR_WORKOUT = 'OUTDOOR_WORKOUT';
  /**
   * Outrigger canoeing type.
   */
  public const EXERCISE_TYPE_OUTRIGGER_CANOEING = 'OUTRIGGER_CANOEING';
  /**
   * Paddleboarding type.
   */
  public const EXERCISE_TYPE_PADDLEBOARDING = 'PADDLEBOARDING';
  /**
   * Padel type.
   */
  public const EXERCISE_TYPE_PADEL = 'PADEL';
  /**
   * Painting type.
   */
  public const EXERCISE_TYPE_PAINTING = 'PAINTING';
  /**
   * Paragliding type.
   */
  public const EXERCISE_TYPE_PARAGLIDING = 'PARAGLIDING';
  /**
   * Para ice hockey type.
   */
  public const EXERCISE_TYPE_PARA_ICE_HOCKEY = 'PARA_ICE_HOCKEY';
  /**
   * Parkour type.
   */
  public const EXERCISE_TYPE_PARKOUR = 'PARKOUR';
  /**
   * Petanque type.
   */
  public const EXERCISE_TYPE_PETANQUE = 'PETANQUE';
  /**
   * Physical therapy type.
   */
  public const EXERCISE_TYPE_PHYSICAL_THERAPY = 'PHYSICAL_THERAPY';
  /**
   * Pickelball type.
   */
  public const EXERCISE_TYPE_PICKELBALL = 'PICKELBALL';
  /**
   * Pilates type.
   */
  public const EXERCISE_TYPE_PILATES = 'PILATES';
  /**
   * Pilates reformer type.
   */
  public const EXERCISE_TYPE_PILATES_REFORMER = 'PILATES_REFORMER';
  /**
   * Platform tennis type.
   */
  public const EXERCISE_TYPE_PLATFORM_TENNIS = 'PLATFORM_TENNIS';
  /**
   * Plyometrics type.
   */
  public const EXERCISE_TYPE_PLYOMETRICS = 'PLYOMETRICS';
  /**
   * Pole fitness type.
   */
  public const EXERCISE_TYPE_POLE_FITNESS = 'POLE_FITNESS';
  /**
   * Polo type.
   */
  public const EXERCISE_TYPE_POLO = 'POLO';
  /**
   * Popping and locking type.
   */
  public const EXERCISE_TYPE_POPPING_AND_LOCKING = 'POPPING_AND_LOCKING';
  /**
   * Powerlifting type.
   */
  public const EXERCISE_TYPE_POWERLIFTING = 'POWERLIFTING';
  /**
   * Power walking type.
   */
  public const EXERCISE_TYPE_POWER_WALKING = 'POWER_WALKING';
  /**
   * Pranayama type.
   */
  public const EXERCISE_TYPE_PRANAYAMA = 'PRANAYAMA';
  /**
   * Pure Barre type.
   */
  public const EXERCISE_TYPE_PURE_BARRE = 'PURE_BARRE';
  /**
   * Pvolve type.
   */
  public const EXERCISE_TYPE_PVOLVE = 'PVOLVE';
  /**
   * Race car driving type.
   */
  public const EXERCISE_TYPE_RACE_CAR_DRIVING = 'RACE_CAR_DRIVING';
  /**
   * Race walking type.
   */
  public const EXERCISE_TYPE_RACE_WALKING = 'RACE_WALKING';
  /**
   * Racing wheelchair type.
   */
  public const EXERCISE_TYPE_RACING_WHEELCHAIR = 'RACING_WHEELCHAIR';
  /**
   * Racketlon type.
   */
  public const EXERCISE_TYPE_RACKETLON = 'RACKETLON';
  /**
   * Racket sports type.
   */
  public const EXERCISE_TYPE_RACKET_SPORTS = 'RACKET_SPORTS';
  /**
   * Racquetball type.
   */
  public const EXERCISE_TYPE_RACQUETBALL = 'RACQUETBALL';
  /**
   * Resistance bands type.
   */
  public const EXERCISE_TYPE_RESISTANCE_BANDS = 'RESISTANCE_BANDS';
  /**
   * Rock climbing type.
   */
  public const EXERCISE_TYPE_ROCK_CLIMBING = 'ROCK_CLIMBING';
  /**
   * Rollerblading type.
   */
  public const EXERCISE_TYPE_ROLLERBLADING = 'ROLLERBLADING';
  /**
   * Roller skating type.
   */
  public const EXERCISE_TYPE_ROLLER_SKATING = 'ROLLER_SKATING';
  /**
   * Roller skiing type.
   */
  public const EXERCISE_TYPE_ROLLER_SKIING = 'ROLLER_SKIING';
  /**
   * Rowing type.
   */
  public const EXERCISE_TYPE_ROWING = 'ROWING';
  /**
   * Rowing machine type.
   */
  public const EXERCISE_TYPE_ROWING_MACHINE = 'ROWING_MACHINE';
  /**
   * Row House type.
   */
  public const EXERCISE_TYPE_ROW_HOUSE = 'ROW_HOUSE';
  /**
   * Rucking type.
   */
  public const EXERCISE_TYPE_RUCKING = 'RUCKING';
  /**
   * Rugby type.
   */
  public const EXERCISE_TYPE_RUGBY = 'RUGBY';
  /**
   * Rumble Boxing type.
   */
  public const EXERCISE_TYPE_RUMBLE_BOXING = 'RUMBLE_BOXING';
  /**
   * Running type.
   */
  public const EXERCISE_TYPE_RUNNING = 'RUNNING';
  /**
   * Sailing type.
   */
  public const EXERCISE_TYPE_SAILING = 'SAILING';
  /**
   * Salsa type.
   */
  public const EXERCISE_TYPE_SALSA = 'SALSA';
  /**
   * Sambo type.
   */
  public const EXERCISE_TYPE_SAMBO = 'SAMBO';
  /**
   * Sandbag training type.
   */
  public const EXERCISE_TYPE_SANDBAG_TRAINING = 'SANDBAG_TRAINING';
  /**
   * Sauna type.
   */
  public const EXERCISE_TYPE_SAUNA = 'SAUNA';
  /**
   * Savate type.
   */
  public const EXERCISE_TYPE_SAVATE = 'SAVATE';
  /**
   * Scootering type.
   */
  public const EXERCISE_TYPE_SCOOTERING = 'SCOOTERING';
  /**
   * Scuba diving type.
   */
  public const EXERCISE_TYPE_SCUBA_DIVING = 'SCUBA_DIVING';
  /**
   * Sepak takraw type.
   */
  public const EXERCISE_TYPE_SEPAK_TAKRAW = 'SEPAK_TAKRAW';
  /**
   * Shooting type.
   */
  public const EXERCISE_TYPE_SHOOTING = 'SHOOTING';
  /**
   * Shoveling type.
   */
  public const EXERCISE_TYPE_SHOVELING = 'SHOVELING';
  /**
   * Showering type.
   */
  public const EXERCISE_TYPE_SHOWERING = 'SHOWERING';
  /**
   * Shuffle dance type.
   */
  public const EXERCISE_TYPE_SHUFFLE_DANCE = 'SHUFFLE_DANCE';
  /**
   * Skateboarding type.
   */
  public const EXERCISE_TYPE_SKATEBOARDING = 'SKATEBOARDING';
  /**
   * Skating type.
   */
  public const EXERCISE_TYPE_SKATING = 'SKATING';
  /**
   * Skeleton type.
   */
  public const EXERCISE_TYPE_SKELETON = 'SKELETON';
  /**
   * Skiing type.
   */
  public const EXERCISE_TYPE_SKIING = 'SKIING';
  /**
   * Skijoring type.
   */
  public const EXERCISE_TYPE_SKIJORING = 'SKIJORING';
  /**
   * Skimboarding type.
   */
  public const EXERCISE_TYPE_SKIMBOARDING = 'SKIMBOARDING';
  /**
   * SkiErg type.
   */
  public const EXERCISE_TYPE_SKI_ERG = 'SKI_ERG';
  /**
   * Skydiving type.
   */
  public const EXERCISE_TYPE_SKYDIVING = 'SKYDIVING';
  /**
   * Skyrunning type.
   */
  public const EXERCISE_TYPE_SKYRUNNING = 'SKYRUNNING';
  /**
   * Slacklining type.
   */
  public const EXERCISE_TYPE_SLACKLINING = 'SLACKLINING';
  /**
   * Sledding type.
   */
  public const EXERCISE_TYPE_SLEDDING = 'SLEDDING';
  /**
   * Sled push type.
   */
  public const EXERCISE_TYPE_SLED_PUSH = 'SLED_PUSH';
  /**
   * Snorkeling type.
   */
  public const EXERCISE_TYPE_SNORKELING = 'SNORKELING';
  /**
   * Snowboarding type.
   */
  public const EXERCISE_TYPE_SNOWBOARDING = 'SNOWBOARDING';
  /**
   * Snowmobiling type.
   */
  public const EXERCISE_TYPE_SNOWMOBILING = 'SNOWMOBILING';
  /**
   * Snowshoeing type.
   */
  public const EXERCISE_TYPE_SNOWSHOEING = 'SNOWSHOEING';
  /**
   * Snow sport type.
   */
  public const EXERCISE_TYPE_SNOW_SPORT = 'SNOW_SPORT';
  /**
   * Soccer type.
   */
  public const EXERCISE_TYPE_SOCCER = 'SOCCER';
  /**
   * Softball type.
   */
  public const EXERCISE_TYPE_SOFTBALL = 'SOFTBALL';
  /**
   * Solidcore type.
   */
  public const EXERCISE_TYPE_SOLIDCORE = 'SOLIDCORE';
  /**
   * Somatic movement type.
   */
  public const EXERCISE_TYPE_SOMATIC_MOVEMENT = 'SOMATIC_MOVEMENT';
  /**
   * SoulCycle type.
   */
  public const EXERCISE_TYPE_SOULCYCLE = 'SOULCYCLE';
  /**
   * Spearfishing type.
   */
  public const EXERCISE_TYPE_SPEARFISHING = 'SPEARFISHING';
  /**
   * Speed skating type.
   */
  public const EXERCISE_TYPE_SPEED_SKATING = 'SPEED_SKATING';
  /**
   * Spikeball type.
   */
  public const EXERCISE_TYPE_SPIKEBALL = 'SPIKEBALL';
  /**
   * Spinning type.
   */
  public const EXERCISE_TYPE_SPINNING = 'SPINNING';
  /**
   * Splitboarding type.
   */
  public const EXERCISE_TYPE_SPLITBOARDING = 'SPLITBOARDING';
  /**
   * Sport type.
   */
  public const EXERCISE_TYPE_SPORT = 'SPORT';
  /**
   * Squash type.
   */
  public const EXERCISE_TYPE_SQUASH = 'SQUASH';
  /**
   * Stairclimber type.
   */
  public const EXERCISE_TYPE_STAIRCLIMBER = 'STAIRCLIMBER';
  /**
   * Stationary bike type.
   */
  public const EXERCISE_TYPE_STATIONARY_BIKE = 'STATIONARY_BIKE';
  /**
   * Steam room type.
   */
  public const EXERCISE_TYPE_STEAM_ROOM = 'STEAM_ROOM';
  /**
   * Step aerobics type.
   */
  public const EXERCISE_TYPE_STEP_AEROBICS = 'STEP_AEROBICS';
  /**
   * Step training type.
   */
  public const EXERCISE_TYPE_STEP_TRAINING = 'STEP_TRAINING';
  /**
   * Strength training type.
   */
  public const EXERCISE_TYPE_STRENGTH_TRAINING = 'STRENGTH_TRAINING';
  /**
   * Stretching type.
   */
  public const EXERCISE_TYPE_STRETCHING = 'STRETCHING';
  /**
   * Stroller-based fitness workout type.
   */
  public const EXERCISE_TYPE_STROLLER_FITNESS = 'STROLLER_FITNESS';
  /**
   * Stroller run type.
   */
  public const EXERCISE_TYPE_STROLLER_RUN = 'STROLLER_RUN';
  /**
   * Stroller walk type.
   */
  public const EXERCISE_TYPE_STROLLER_WALK = 'STROLLER_WALK';
  /**
   * Sumo wrestling type.
   */
  public const EXERCISE_TYPE_SUMO_WRESTLING = 'SUMO_WRESTLING';
  /**
   * Surfing type.
   */
  public const EXERCISE_TYPE_SURFING = 'SURFING';
  /**
   * Surfski type.
   */
  public const EXERCISE_TYPE_SURFSKI = 'SURFSKI';
  /**
   * Swimming type.
   */
  public const EXERCISE_TYPE_SWIMMING = 'SWIMMING';
  /**
   * Swimming open water type.
   */
  public const EXERCISE_TYPE_SWIMMING_OPEN_WATER = 'SWIMMING_OPEN_WATER';
  /**
   * Swimming pool type.
   */
  public const EXERCISE_TYPE_SWIMMING_POOL = 'SWIMMING_POOL';
  /**
   * Swim run type.
   */
  public const EXERCISE_TYPE_SWIM_RUN = 'SWIM_RUN';
  /**
   * Swing dance type.
   */
  public const EXERCISE_TYPE_SWING_DANCE = 'SWING_DANCE';
  /**
   * Synchronized swimming type.
   */
  public const EXERCISE_TYPE_SYNCHRONIZED_SWIMMING = 'SYNCHRONIZED_SWIMMING';
  /**
   * Tabata workout type.
   */
  public const EXERCISE_TYPE_TABATA_WORKOUT = 'TABATA_WORKOUT';
  /**
   * Table tennis type.
   */
  public const EXERCISE_TYPE_TABLE_TENNIS = 'TABLE_TENNIS';
  /**
   * Taekwondo type.
   */
  public const EXERCISE_TYPE_TAEKWONDO = 'TAEKWONDO';
  /**
   * Tai chi type.
   */
  public const EXERCISE_TYPE_TAI_CHI = 'TAI_CHI';
  /**
   * Tango type.
   */
  public const EXERCISE_TYPE_TANGO = 'TANGO';
  /**
   * Tap dance type.
   */
  public const EXERCISE_TYPE_TAP_DANCE = 'TAP_DANCE';
  /**
   * Tchoukball type.
   */
  public const EXERCISE_TYPE_TCHOUKBALL = 'TCHOUKBALL';
  /**
   * Technical diving type.
   */
  public const EXERCISE_TYPE_TECHNICAL_DIVING = 'TECHNICAL_DIVING';
  /**
   * Tennis type.
   */
  public const EXERCISE_TYPE_TENNIS = 'TENNIS';
  /**
   * TITLE Boxing Club type.
   */
  public const EXERCISE_TYPE_TITLE_BOXING_CLUB = 'TITLE_BOXING_CLUB';
  /**
   * Track and field type.
   */
  public const EXERCISE_TYPE_TRACK_AND_FIELD = 'TRACK_AND_FIELD';
  /**
   * Track cycling type.
   */
  public const EXERCISE_TYPE_TRACK_CYCLING = 'TRACK_CYCLING';
  /**
   * Track running type.
   */
  public const EXERCISE_TYPE_TRACK_RUN = 'TRACK_RUN';
  /**
   * Trail run type.
   */
  public const EXERCISE_TYPE_TRAIL_RUN = 'TRAIL_RUN';
  /**
   * Train travel type.
   */
  public const EXERCISE_TYPE_TRAIN_TRAVEL = 'TRAIN_TRAVEL';
  /**
   * Trampoline type.
   */
  public const EXERCISE_TYPE_TRAMPOLINE = 'TRAMPOLINE';
  /**
   * Treadmill type.
   */
  public const EXERCISE_TYPE_TREADMILL = 'TREADMILL';
  /**
   * Treadmill walk type.
   */
  public const EXERCISE_TYPE_TREADMILL_WALK = 'TREADMILL_WALK';
  /**
   * Triathlon type.
   */
  public const EXERCISE_TYPE_TRIATHLON = 'TRIATHLON';
  /**
   * Trx type.
   */
  public const EXERCISE_TYPE_TRX = 'TRX';
  /**
   * Ultimate frisbee type.
   */
  public const EXERCISE_TYPE_ULTIMATE_FRISBEE = 'ULTIMATE_FRISBEE';
  /**
   * Ultra running type.
   */
  public const EXERCISE_TYPE_ULTRA_RUNNING = 'ULTRA_RUNNING';
  /**
   * Unicycling type.
   */
  public const EXERCISE_TYPE_UNICYCLING = 'UNICYCLING';
  /**
   * Via ferrata type.
   */
  public const EXERCISE_TYPE_VIA_FERRATA = 'VIA_FERRATA';
  /**
   * Voguing type.
   */
  public const EXERCISE_TYPE_VOGUING = 'VOGUING';
  /**
   * Volleyball type.
   */
  public const EXERCISE_TYPE_VOLLEYBALL = 'VOLLEYBALL';
  /**
   * Volleyball beach type.
   */
  public const EXERCISE_TYPE_VOLLEYBALL_BEACH = 'VOLLEYBALL_BEACH';
  /**
   * VR fitness type.
   */
  public const EXERCISE_TYPE_VR_FITNESS = 'VR_FITNESS';
  /**
   * Wakeboarding type.
   */
  public const EXERCISE_TYPE_WAKEBOARDING = 'WAKEBOARDING';
  /**
   * Wakesurfing type.
   */
  public const EXERCISE_TYPE_WAKESURFING = 'WAKESURFING';
  /**
   * Walking type.
   */
  public const EXERCISE_TYPE_WALKING = 'WALKING';
  /**
   * Walk with weights type.
   */
  public const EXERCISE_TYPE_WALK_WITH_WEIGHTS = 'WALK_WITH_WEIGHTS';
  /**
   * Water aerobics type.
   */
  public const EXERCISE_TYPE_WATER_AEROBICS = 'WATER_AEROBICS';
  /**
   * Water jogging type.
   */
  public const EXERCISE_TYPE_WATER_JOGGING = 'WATER_JOGGING';
  /**
   * Water polo type.
   */
  public const EXERCISE_TYPE_WATER_POLO = 'WATER_POLO';
  /**
   * Water skiing type.
   */
  public const EXERCISE_TYPE_WATER_SKIING = 'WATER_SKIING';
  /**
   * Water sport type.
   */
  public const EXERCISE_TYPE_WATER_SPORT = 'WATER_SPORT';
  /**
   * Water tubing type.
   */
  public const EXERCISE_TYPE_WATER_TUBING = 'WATER_TUBING';
  /**
   * Water volleyball type.
   */
  public const EXERCISE_TYPE_WATER_VOLLEYBALL = 'WATER_VOLLEYBALL';
  /**
   * Weeding type.
   */
  public const EXERCISE_TYPE_WEEDING = 'WEEDING';
  /**
   * Weightlifting type.
   */
  public const EXERCISE_TYPE_WEIGHTLIFTING = 'WEIGHTLIFTING';
  /**
   * Weight machines type.
   */
  public const EXERCISE_TYPE_WEIGHT_MACHINES = 'WEIGHT_MACHINES';
  /**
   * Weights type.
   */
  public const EXERCISE_TYPE_WEIGHTS = 'WEIGHTS';
  /**
   * Wheelchair type.
   */
  public const EXERCISE_TYPE_WHEELCHAIR = 'WHEELCHAIR';
  /**
   * Wheelchair basketball type.
   */
  public const EXERCISE_TYPE_WHEELCHAIR_BASKETBALL = 'WHEELCHAIR_BASKETBALL';
  /**
   * Wheelchair racket sports type.
   */
  public const EXERCISE_TYPE_WHEELCHAIR_RACKET_SPORTS = 'WHEELCHAIR_RACKET_SPORTS';
  /**
   * Wheelchair rugby type.
   */
  public const EXERCISE_TYPE_WHEELCHAIR_RUGBY = 'WHEELCHAIR_RUGBY';
  /**
   * Wheelchair tennis type.
   */
  public const EXERCISE_TYPE_WHEELCHAIR_TENNIS = 'WHEELCHAIR_TENNIS';
  /**
   * Whitewater rafting type.
   */
  public const EXERCISE_TYPE_WHITEWATER_RAFTING = 'WHITEWATER_RAFTING';
  /**
   * Windsurfing type.
   */
  public const EXERCISE_TYPE_WINDSURFING = 'WINDSURFING';
  /**
   * Wing chun type.
   */
  public const EXERCISE_TYPE_WING_CHUN = 'WING_CHUN';
  /**
   * Workout type.
   */
  public const EXERCISE_TYPE_WORKOUT = 'WORKOUT';
  /**
   * Wrestling type.
   */
  public const EXERCISE_TYPE_WRESTLING = 'WRESTLING';
  /**
   * Y7 Studio type.
   */
  public const EXERCISE_TYPE_Y7_STUDIO = 'Y7_STUDIO';
  /**
   * General outdoor yard maintenance type.
   */
  public const EXERCISE_TYPE_YARD_WORK = 'YARD_WORK';
  /**
   * Yoga type.
   */
  public const EXERCISE_TYPE_YOGA = 'YOGA';
  /**
   * Acro yoga type.
   */
  public const EXERCISE_TYPE_YOGA_ACRO = 'YOGA_ACRO';
  /**
   * Aerial yoga type.
   */
  public const EXERCISE_TYPE_YOGA_AERIAL = 'YOGA_AERIAL';
  /**
   * Ashtanga yoga type.
   */
  public const EXERCISE_TYPE_YOGA_ASHTANGA = 'YOGA_ASHTANGA';
  /**
   * Yoga bikram type.
   */
  public const EXERCISE_TYPE_YOGA_BIKRAM = 'YOGA_BIKRAM';
  /**
   * Yoga hatha type.
   */
  public const EXERCISE_TYPE_YOGA_HATHA = 'YOGA_HATHA';
  /**
   * Kundalini yoga type.
   */
  public const EXERCISE_TYPE_YOGA_KUNDALINI = 'YOGA_KUNDALINI';
  /**
   * Yoga power type.
   */
  public const EXERCISE_TYPE_YOGA_POWER = 'YOGA_POWER';
  /**
   * Restorative yoga type.
   */
  public const EXERCISE_TYPE_YOGA_RESTORATIVE = 'YOGA_RESTORATIVE';
  /**
   * Yoga vinyasa type.
   */
  public const EXERCISE_TYPE_YOGA_VINYASA = 'YOGA_VINYASA';
  /**
   * Yin yoga type.
   */
  public const EXERCISE_TYPE_YOGA_YIN = 'YOGA_YIN';
  /**
   * Zumba type.
   */
  public const EXERCISE_TYPE_ZUMBA = 'ZUMBA';
  protected $collection_key = 'splits';
  /**
   * Optional. Duration excluding pauses.
   *
   * @var string
   */
  public $activeDuration;
  /**
   * Output only. Represents the timestamp of the creation of the exercise.
   *
   * @var string
   */
  public $createTime;
  /**
   * Required. The localized, human-readable name of the exercise. For all
   * exercise types other than `OTHER`, the system ignores client input and
   * overrides this field with a generated name based on `exercise_type` (e.g.,
   * "Walking" for `WALKING`). If `exercise_type` is `OTHER`, this field can
   * contain the user's custom, free-form display name.
   *
   * @var string
   */
  public $displayName;
  protected $exerciseEventsType = ExerciseEvent::class;
  protected $exerciseEventsDataType = 'array';
  protected $exerciseMetadataType = ExerciseMetadata::class;
  protected $exerciseMetadataDataType = '';
  /**
   * Required. The type of activity performed during an exercise.
   *
   * @var string
   */
  public $exerciseType;
  protected $intervalType = SessionTimeInterval::class;
  protected $intervalDataType = '';
  protected $metricsSummaryType = MetricsSummary::class;
  protected $metricsSummaryDataType = '';
  /**
   * Optional. Standard free-form notes captured at manual logging.
   *
   * @var string
   */
  public $notes;
  protected $splitSummariesType = SplitSummary::class;
  protected $splitSummariesDataType = 'array';
  protected $splitsType = SplitSummary::class;
  protected $splitsDataType = 'array';
  /**
   * Output only. This is the timestamp of the last update to the exercise.
   *
   * @var string
   */
  public $updateTime;

  /**
   * Optional. Duration excluding pauses.
   *
   * @param string $activeDuration
   */
  public function setActiveDuration($activeDuration)
  {
    $this->activeDuration = $activeDuration;
  }
  /**
   * @return string
   */
  public function getActiveDuration()
  {
    return $this->activeDuration;
  }
  /**
   * Output only. Represents the timestamp of the creation of the exercise.
   *
   * @param string $createTime
   */
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  /**
   * @return string
   */
  public function getCreateTime()
  {
    return $this->createTime;
  }
  /**
   * Required. The localized, human-readable name of the exercise. For all
   * exercise types other than `OTHER`, the system ignores client input and
   * overrides this field with a generated name based on `exercise_type` (e.g.,
   * "Walking" for `WALKING`). If `exercise_type` is `OTHER`, this field can
   * contain the user's custom, free-form display name.
   *
   * @param string $displayName
   */
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  /**
   * @return string
   */
  public function getDisplayName()
  {
    return $this->displayName;
  }
  /**
   * Optional. Exercise events that happen during an exercise, such as pause &
   * restarts.
   *
   * @param ExerciseEvent[] $exerciseEvents
   */
  public function setExerciseEvents($exerciseEvents)
  {
    $this->exerciseEvents = $exerciseEvents;
  }
  /**
   * @return ExerciseEvent[]
   */
  public function getExerciseEvents()
  {
    return $this->exerciseEvents;
  }
  /**
   * Optional. Additional exercise metadata.
   *
   * @param ExerciseMetadata $exerciseMetadata
   */
  public function setExerciseMetadata(ExerciseMetadata $exerciseMetadata)
  {
    $this->exerciseMetadata = $exerciseMetadata;
  }
  /**
   * @return ExerciseMetadata
   */
  public function getExerciseMetadata()
  {
    return $this->exerciseMetadata;
  }
  /**
   * Required. The type of activity performed during an exercise.
   *
   * Accepted values: EXERCISE_TYPE_UNSPECIFIED, ACTIVITY, AEROBATICS,
   * AEROBIC_WORKOUT, AFROBEATS, AIKIDO, AQUATHLON, AQUA_CYCLING, ARCHERY,
   * ASSAULT_BIKE, ATV_RIDING, AXE_THROWING, BABY_CARRYING, BACHATA,
   * BACKCOUNTRY_SKIING, BACKPACKING, BADMINTON, BALLET, BALLROOM_DANCE, BARRE3,
   * BARRE_CLASS, BARRYS, BASEBALL, BASKETBALL, BATTLE_ROPES, BELLY_DANCE,
   * BHANGRA, BIATHLON, BIKEPACKING, BIKING, BILLIARDS, BLIND_FOOTBALL, BMX,
   * BOBSLEIGH, BOCCE_BALL, BODYBOARDING, BODY_FIT_TRAINING, BODY_WEIGHT,
   * BOLLYWOOD_DANCE, BOLLYX, BOOTCAMP, BOULDERING, BOULES, BOWLING, BOXING,
   * BREAKDANCING, CALISTHENICS, CAMOGIE, CANICROSS, CANOEING, CANOE_POLO,
   * CANYONING, CAPOEIRA, CARDIO_KICKBOXING, CARDIO_SCULPT, CARDIO_WORKOUT,
   * CARPENTRY, CATCH_WRESTLING, CAVING, CHEERLEADING, CHILDCARE,
   * CIRCUIT_TRAINING, CLEANING, CLIMBING, CLOGGING, CLUB_PILATES, COLD_PLUNGE,
   * CONTEMPORARY_DANCE, CONTRAST_THERAPY, COOKING, COREPOWER_YOGA,
   * CORE_TRAINING, CORNHOLE, COUNTRY_TWO_STEP, CRICKET, CROQUET,
   * CROSS_COUNTRY_SKI, CROSS_TRAINING, CROSSFIT, CURLING, CYCLOCROSS,
   * DANCEHALL_DANCE, DANCE_CARDIO, DANCING, DARTS, DEEP_WATER_SOLOING,
   * DISC_GOLF, DIVING, DODGEBALL, DOG_WALKING, DOWNHILL_SKI, DRAGON_BOATING,
   * DRIVING, DRIVING_RANGE, DRY_TOOLING, DUATHLON, ELECTRIC_BIKE,
   * ELECTRIC_SCOOTER, ELLIPTICAL, EQUESTRIAN_SPORTS, ESPORTS, EXERCISE_CLASS,
   * F45_TRAINING, FENCING, FIELD_HOCKEY, FIGURE_SKATING, FISHING,
   * FITNESS_GAMING, FLAG_FOOTBALL, FLAMENCO, FLOORBALL, FOAM_ROLLING, FOILING,
   * FOOTBALL_AMERICAN, FOOTBALL_AUSTRALIAN, FREEDIVING, FREE_WEIGHTS,
   * FRISBEE_PLAYING_GENERAL, FRONTENIS, FUNCTIONAL_STRENGTH_TRAINING, FUTSAL,
   * GAELIC_FOOTBALL, GARDENING, GOALBALL, GOLF, GO_KARTING, GRAVEL_BIKING,
   * GROCERY_SHOPPING, GYMNASTICS, HANDBALL, HAND_CYCLING, HEELS_DANCE, HEMA,
   * HIIT, HIKING, HIP_HOP, HOCKEY, HOEING, HOME_IMPROVEMENT, HORSEBACK_RIDING,
   * HORSESHOES, HOUSEHOLD_CHORES, HOUSE_DANCE, HOUSE_MOVING, HUNTING, HURLING,
   * HYROX, ICE_CLIMBING, ICE_SKATING, INCLINE_RUN, INCLINE_WALK,
   * INDOOR_CLIMBING, INTERVAL_WORKOUT, ISOMETRIC_TRAINING, JAZZ_DANCE,
   * JET_SKIING, JIU_JITSU, JUDO, JUMPING_ROPE, KABADDI, KARATE, KAYAKING,
   * KENDO, KICKBOXING, KITESURFING, KIZOMBA, KNEEBOARDING, KRAV_MAGA, KRUMPING,
   * KUNG_FU, KYUDO, LACROSSE, LATIN_BALLROOM, LAUNDRY, LAWN_BOWLING,
   * LES_MILLS_BODY_COMBAT, LES_MILLS_THE_TRIP, LETHWEI, LINE_DANCING, LUGE,
   * LYRICAL_DANCE, MARTIAL_ARTS, MAT_PILATES, MEDITATE, MERENGUE,
   * MIXED_MARTIAL_ARTS, MOBILITY_TRAINING, MODERN_DANCE, MOTOCROSS, MOTORCYCLE,
   * MOUNTAINEERING, MOUNTAIN_BIKE, MOWING_LAWN, MUAY_THAI, MULTISPORT,
   * MUSICAL_PERFORMANCE, MUSICAL_THEATRE_DANCE, NETBALL, NORDIC_WALKING,
   * OBSTACLE_COURSE_RACING, OLYMPIC_WEIGHTLIFTING, ONE_REBEL, ORANGETHEORY,
   * ORIENTEERING, OTHER, OUTDOOR_BIKE, OUTDOOR_WORKOUT, OUTRIGGER_CANOEING,
   * PADDLEBOARDING, PADEL, PAINTING, PARAGLIDING, PARA_ICE_HOCKEY, PARKOUR,
   * PETANQUE, PHYSICAL_THERAPY, PICKELBALL, PILATES, PILATES_REFORMER,
   * PLATFORM_TENNIS, PLYOMETRICS, POLE_FITNESS, POLO, POPPING_AND_LOCKING,
   * POWERLIFTING, POWER_WALKING, PRANAYAMA, PURE_BARRE, PVOLVE,
   * RACE_CAR_DRIVING, RACE_WALKING, RACING_WHEELCHAIR, RACKETLON,
   * RACKET_SPORTS, RACQUETBALL, RESISTANCE_BANDS, ROCK_CLIMBING, ROLLERBLADING,
   * ROLLER_SKATING, ROLLER_SKIING, ROWING, ROWING_MACHINE, ROW_HOUSE, RUCKING,
   * RUGBY, RUMBLE_BOXING, RUNNING, SAILING, SALSA, SAMBO, SANDBAG_TRAINING,
   * SAUNA, SAVATE, SCOOTERING, SCUBA_DIVING, SEPAK_TAKRAW, SHOOTING, SHOVELING,
   * SHOWERING, SHUFFLE_DANCE, SKATEBOARDING, SKATING, SKELETON, SKIING,
   * SKIJORING, SKIMBOARDING, SKI_ERG, SKYDIVING, SKYRUNNING, SLACKLINING,
   * SLEDDING, SLED_PUSH, SNORKELING, SNOWBOARDING, SNOWMOBILING, SNOWSHOEING,
   * SNOW_SPORT, SOCCER, SOFTBALL, SOLIDCORE, SOMATIC_MOVEMENT, SOULCYCLE,
   * SPEARFISHING, SPEED_SKATING, SPIKEBALL, SPINNING, SPLITBOARDING, SPORT,
   * SQUASH, STAIRCLIMBER, STATIONARY_BIKE, STEAM_ROOM, STEP_AEROBICS,
   * STEP_TRAINING, STRENGTH_TRAINING, STRETCHING, STROLLER_FITNESS,
   * STROLLER_RUN, STROLLER_WALK, SUMO_WRESTLING, SURFING, SURFSKI, SWIMMING,
   * SWIMMING_OPEN_WATER, SWIMMING_POOL, SWIM_RUN, SWING_DANCE,
   * SYNCHRONIZED_SWIMMING, TABATA_WORKOUT, TABLE_TENNIS, TAEKWONDO, TAI_CHI,
   * TANGO, TAP_DANCE, TCHOUKBALL, TECHNICAL_DIVING, TENNIS, TITLE_BOXING_CLUB,
   * TRACK_AND_FIELD, TRACK_CYCLING, TRACK_RUN, TRAIL_RUN, TRAIN_TRAVEL,
   * TRAMPOLINE, TREADMILL, TREADMILL_WALK, TRIATHLON, TRX, ULTIMATE_FRISBEE,
   * ULTRA_RUNNING, UNICYCLING, VIA_FERRATA, VOGUING, VOLLEYBALL,
   * VOLLEYBALL_BEACH, VR_FITNESS, WAKEBOARDING, WAKESURFING, WALKING,
   * WALK_WITH_WEIGHTS, WATER_AEROBICS, WATER_JOGGING, WATER_POLO, WATER_SKIING,
   * WATER_SPORT, WATER_TUBING, WATER_VOLLEYBALL, WEEDING, WEIGHTLIFTING,
   * WEIGHT_MACHINES, WEIGHTS, WHEELCHAIR, WHEELCHAIR_BASKETBALL,
   * WHEELCHAIR_RACKET_SPORTS, WHEELCHAIR_RUGBY, WHEELCHAIR_TENNIS,
   * WHITEWATER_RAFTING, WINDSURFING, WING_CHUN, WORKOUT, WRESTLING, Y7_STUDIO,
   * YARD_WORK, YOGA, YOGA_ACRO, YOGA_AERIAL, YOGA_ASHTANGA, YOGA_BIKRAM,
   * YOGA_HATHA, YOGA_KUNDALINI, YOGA_POWER, YOGA_RESTORATIVE, YOGA_VINYASA,
   * YOGA_YIN, ZUMBA
   *
   * @param self::EXERCISE_TYPE_* $exerciseType
   */
  public function setExerciseType($exerciseType)
  {
    $this->exerciseType = $exerciseType;
  }
  /**
   * @return self::EXERCISE_TYPE_*
   */
  public function getExerciseType()
  {
    return $this->exerciseType;
  }
  /**
   * Required. Observed exercise interval
   *
   * @param SessionTimeInterval $interval
   */
  public function setInterval(SessionTimeInterval $interval)
  {
    $this->interval = $interval;
  }
  /**
   * @return SessionTimeInterval
   */
  public function getInterval()
  {
    return $this->interval;
  }
  /**
   * Required. Summary metrics for this exercise ( )
   *
   * @param MetricsSummary $metricsSummary
   */
  public function setMetricsSummary(MetricsSummary $metricsSummary)
  {
    $this->metricsSummary = $metricsSummary;
  }
  /**
   * @return MetricsSummary
   */
  public function getMetricsSummary()
  {
    return $this->metricsSummary;
  }
  /**
   * Optional. Standard free-form notes captured at manual logging.
   *
   * @param string $notes
   */
  public function setNotes($notes)
  {
    $this->notes = $notes;
  }
  /**
   * @return string
   */
  public function getNotes()
  {
    return $this->notes;
  }
  /**
   * Optional. Laps or splits recorded within an exercise. Laps could be split
   * based on distance or other criteria (duration, etc.) Laps should not be
   * overlapping with each other.
   *
   * @param SplitSummary[] $splitSummaries
   */
  public function setSplitSummaries($splitSummaries)
  {
    $this->splitSummaries = $splitSummaries;
  }
  /**
   * @return SplitSummary[]
   */
  public function getSplitSummaries()
  {
    return $this->splitSummaries;
  }
  /**
   * Optional. The default split is 1 km or 1 mile. - if the movement distance
   * is less than the default, then there are no splits - if the movement
   * distance is greater than or equal to the default, then we have splits
   *
   * @param SplitSummary[] $splits
   */
  public function setSplits($splits)
  {
    $this->splits = $splits;
  }
  /**
   * @return SplitSummary[]
   */
  public function getSplits()
  {
    return $this->splits;
  }
  /**
   * Output only. This is the timestamp of the last update to the exercise.
   *
   * @param string $updateTime
   */
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  /**
   * @return string
   */
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Exercise::class, 'Google_Service_GoogleHealthAPI_Exercise');
