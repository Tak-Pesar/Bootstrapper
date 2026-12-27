# TL Layer Changelog

Every layer of the Telegram API schema that is preserved in [`schemas/layers`](layers) , compared with the archived layer before it

This file is generated from the archived schema files by `php tools/run.php changelog` , the complete declarations of every change are in [`changelog.json`](changelog.json)

* Archived layers : 238 , from layer 1 to layer 238
* Layers without an official source : none

| Layer | Date | Source | Constructors | Methods | Types |
|---|---|---|---|---|---|
| [Layer 238](#layer-238) | 2026-12-09 | tdlib/td | -2 ~3 | -6 | -2 |
| [Layer 237](#layer-237) | 2026-12-07 | telegramdesktop/tdesktop | +13 ~3 | +14 ~1 | +10 |
| [Layer 236](#layer-236) | 2026-12-03 | telegramdesktop/tdesktop | +6 ~1 | +4 | +3 |
| [Layer 235](#layer-235) | 2026-12-03 | telegramdesktop/tdesktop | +17 ~5 | +17 ~1 | +9 |
| [Layer 234](#layer-234) | 2026-11-22 | telegramdesktop/tdesktop | +18 ~18 | +11 ~2 | +7 |
| [Layer 233](#layer-233) | 2026-11-05 | telegramdesktop/tdesktop | +19 ~2 | +8 ~1 | +4 |
| [Layer 232](#layer-232) | 2026-10-20 | telegramdesktop/tdesktop | +15 ~6 | +9 ~1 | +8 |
| [Layer 231](#layer-231) | 2026-10-17 | telegramdesktop/tdesktop | +1 ~1 | ~1 | +1 |
| [Layer 230](#layer-230) | 2026-10-08 | telegramdesktop/tdesktop | +47 -1 ~3 | +37 ~3 | +33 |
| [Layer 229](#layer-229) | 2026-08-22 | telegramdesktop/tdesktop | +32 -17 ~14 | +7 ~3 | +8 |
| [Layer 228](#layer-228) | 2026-07-10 | telegramdesktop/tdesktop | +23 ~6 | +16 ~2 | +7 |
| [Layer 227](#layer-227) | 2026-06-12 | telegramdesktop/tdesktop | +33 ~12 | +1 ~6 | +3 |
| [Layer 226](#layer-226) | 2026-06-09 | telegramdesktop/tdesktop | +13 ~4 | +6 ~3 | +4 |
| [Layer 225](#layer-225) | 2026-05-11 | telegramdesktop/tdesktop | +14 ~7 | +14 ~2 | +6 |
| [Layer 224](#layer-224) | 2026-03-30 | telegramdesktop/tdesktop | +14 ~20 | +12 ~7 | +4 |
| [Layer 223](#layer-223) | 2026-02-28 | telegramdesktop/tdesktop | +5 ~12 | +5 -2 ~4 | 0 |
| [Layer 222](#layer-222) | 2026-02-01 | telegramdesktop/tdesktop | +9 ~28 | +3 ~2 | +2 |
| [Layer 221](#layer-221) | 2025-12-29 | telegramdesktop/tdesktop | +6 ~2 | +2 | +2 |
| [Layer 220](#layer-220) | 2025-12-05 | telegramdesktop/tdesktop | +6 ~11 | +3 | +3 |
| [Layer 219](#layer-219) | 2025-12-05 | telegramdesktop/tdesktop | +7 ~2 | +6 ~1 | +6 |
| [Layer 218](#layer-218) | 2025-11-15 | telegramdesktop/tdesktop | +17 ~3 | +3 | +9 |
| [Layer 217](#layer-217) | 2025-11-15 | telegramdesktop/tdesktop | +8 ~15 | +5 ~9 | +4 |
| [Layer 216](#layer-216) | 2025-10-10 | telegramdesktop/tdesktop | +8 -2 ~12 | +11 -7 ~4 | 0 |
| [Layer 215](#layer-215) | 2025-10-10 | telegramdesktop/tdesktop | +3 ~6 | +1 ~1 | +1 |
| [Layer 214](#layer-214) | 2025-08-31 | telegramdesktop/tdesktop | +7 ~4 | +1 ~1 | +3 |
| [Layer 213](#layer-213) | 2025-08-31 | telegramdesktop/tdesktop | +14 ~8 | +7 | +4 |
| [Layer 212](#layer-212) | 2025-08-31 | telegramdesktop/tdesktop | +2 ~5 | +1 ~1 | +1 |
| [Layer 211](#layer-211) | 2025-08-15 | telegramdesktop/tdesktop | +5 ~7 | +7 ~3 | +3 |
| [Layer 210](#layer-210) | 2025-07-23 | telegramdesktop/tdesktop | +4 ~4 | +5 ~1 | +3 |
| [Layer 209](#layer-209) | 2025-07-14 | telegramdesktop/tdesktop | 0 | 0 | 0 |
| [Layer 208](#layer-208) | 2025-07-11 | telegramdesktop/tdesktop | ~2 | 0 | 0 |
| [Layer 207](#layer-207) | 2025-07-04 | telegramdesktop/tdesktop | ~3 | 0 | 0 |
| [Layer 206](#layer-206) | 2025-07-01 | telegramdesktop/tdesktop | +8 -8 ~6 | +1 -3 ~9 | +1 -5 |
| [Layer 205](#layer-205) | 2025-06-27 | telegramdesktop/tdesktop | +7 ~4 | +3 -1 ~2 | +3 |
| [Layer 204](#layer-204) | 2025-06-04 | telegramdesktop/tdesktop | +4 ~7 | +3 ~11 | 0 |
| [Layer 203](#layer-203) | 2025-05-05 | telegramdesktop/tdesktop | +10 ~8 | +3 ~1 | +5 |
| [Layer 202](#layer-202) | 2025-05-01 | telegramdesktop/tdesktop | +6 -1 ~7 | +5 ~3 | 0 |
| [Layer 201](#layer-201) | 2025-03-26 | telegramdesktop/tdesktop | +10 ~4 | +2 -1 ~4 | +4 |
| [Layer 200](#layer-200) | 2025-03-07 | telegramdesktop/tdesktop | +7 -1 ~10 | +5 -1 ~5 | +2 -1 |
| [Layer 199](#layer-199) | 2025-02-12 | telegramdesktop/tdesktop | +3 ~2 | +1 ~3 | +1 |
| [Layer 198](#layer-198) | 2025-02-12 | telegramdesktop/tdesktop | +7 -3 ~14 | +5 -2 ~5 | +4 -2 |
| [Layer 197](#layer-197) | 2025-01-22 | telegramdesktop/tdesktop | +4 ~1 | +1 ~2 | +2 |
| [Layer 196](#layer-196) | 2024-12-31 | telegramdesktop/tdesktop | +14 ~23 | +8 ~5 | +5 |
| [Layer 195](#layer-195) | 2024-12-04 | telegramdesktop/tdesktop | +8 ~5 | +8 ~1 | +7 |
| [Layer 194](#layer-194) | 2024-11-17 | tdlib/td | -2 ~2 | ~1 | -1 |
| [Layer 193](#layer-193) | 2024-11-17 | telegramdesktop/tdesktop | +10 ~7 | +6 ~4 | +3 |
| [Layer 192](#layer-192) | 2024-10-31 | telegramdesktop/tdesktop | +1 ~4 | +4 -4 ~8 | 0 |
| [Layer 191](#layer-191) | 2024-10-26 | telegramdesktop/tdesktop | ~1 | 0 | 0 |
| [Layer 190](#layer-190) | 2024-10-14 | telegramdesktop/tdesktop | ~3 | 0 | 0 |
| [Layer 189](#layer-189) | 2024-10-04 | telegramdesktop/tdesktop | +12 ~2 | +4 ~3 | +6 |
| [Layer 188](#layer-188) | 2024-09-19 | telegramdesktop/tdesktop | +1 ~2 | ~1 | 0 |
| [Layer 187](#layer-187) | 2024-09-06 | telegramdesktop/tdesktop | +8 ~10 | +2 ~1 | +2 |
| [Layer 186](#layer-186) | 2024-08-14 | telegramdesktop/tdesktop | +7 ~11 | +5 ~5 | +3 |
| [Layer 185](#layer-185) | 2024-07-31 | telegramdesktop/tdesktop | +9 -1 ~5 | +9 ~1 | +4 |
| [Layer 184](#layer-184) | 2024-07-17 | telegramdesktop/tdesktop | +1 ~1 | 0 | 0 |
| [Layer 183](#layer-183) | 2024-06-30 | telegramdesktop/tdesktop | +5 -2 ~5 | +2 ~3 | +2 -2 |
| [Layer 182](#layer-182) | 2024-06-30 | telegramdesktop/tdesktop | +9 ~4 | +3 ~2 | +6 |
| [Layer 181](#layer-181) | 2024-05-30 | telegramdesktop/tdesktop | +15 ~3 | +8 | +5 |
| [Layer 180](#layer-180) | 2024-05-30 | telegramdesktop/tdesktop | +4 ~2 | +4 ~5 | +2 |
| [Layer 179](#layer-179) | 2024-05-01 | telegramdesktop/tdesktop | +5 ~3 | +2 | +1 |
| [Layer 178](#layer-178) | 2024-04-23 | telegramdesktop/tdesktop | +5 -1 ~6 | +4 ~3 | +2 -1 |
| [Layer 177](#layer-177) | 2024-04-01 | telegramdesktop/tdesktop | +41 -1 ~9 | +21 ~8 | +24 |
| [Layer 176](#layer-176) | 2024-03-08 | telegramdesktop/tdesktop | +28 ~4 | +16 ~7 | +18 |
| [Layer 175](#layer-175) | 2024-03-08 | telegramdesktop/tdesktop | +4 | +7 | +3 |
| [Layer 174](#layer-174) | 2024-02-15 | telegramdesktop/tdesktop | +2 ~6 | +2 | 0 |
| [Layer 173](#layer-173) | 2024-02-01 | telegramdesktop/tdesktop | 0 | ~2 | 0 |
| [Layer 172](#layer-172) | 2024-01-17 | telegramdesktop/tdesktop | +1 ~6 | +2 | +1 |
| [Layer 171](#layer-171) | 2024-01-16 | telegramdesktop/tdesktop | +4 ~1 | +3 ~1 | +2 |
| [Layer 170](#layer-170) | 2023-12-31 | telegramdesktop/tdesktop | +6 ~3 | +6 ~4 | +2 |
| [Layer 169](#layer-169) | 2023-12-22 | telegramdesktop/tdesktop | +1 ~2 | +1 ~1 | 0 |
| [Layer 168](#layer-168) | 2023-12-16 | telegramdesktop/tdesktop | +15 -2 ~10 | +3 -1 ~3 | +2 |
| [Layer 167](#layer-167) | 2023-11-28 | telegramdesktop/tdesktop | +17 -2 ~13 | +8 ~3 | +9 -1 |
| [Layer 166](#layer-166) | 2023-10-26 | telegramdesktop/tdesktop | +21 -5 ~17 | +12 -4 ~6 | +9 -4 |
| [Layer 165](#layer-165) | 2023-09-28 | telegramdesktop/tdesktop | +1 ~1 | ~1 | +1 |
| [Layer 164](#layer-164) | 2023-09-22 | telegramdesktop/tdesktop | +8 -2 ~15 | +9 -4 ~15 | +6 -2 |
| [Layer 163](#layer-163) | 2023-09-12 | telegramdesktop/tdesktop | +1 ~4 | ~2 | 0 |
| [Layer 162](#layer-162) | 2023-09-04 | telegramdesktop/tdesktop | ~3 | +4 | 0 |
| [Layer 161](#layer-161) | 2023-08-14 | telegramdesktop/tdesktop | +7 ~8 | +3 ~6 | +3 |
| [Layer 160](#layer-160) | 2023-07-20 | telegramdesktop/tdesktop | +24 ~8 | +20 ~8 | +11 |
| [Layer 159](#layer-159) | 2023-07-20 | telegramdesktop/tdesktop | +6 -3 ~6 | +2 -1 ~1 | +2 -1 |
| [Layer 158](#layer-158) | 2023-04-11 | telegramdesktop/tdesktop | +12 ~3 | +14 ~5 | +7 |
| [Layer 157](#layer-157) | unknown | DrKLO/Telegram | ~1 | 0 | 0 |
| [Layer 156](#layer-156) | 2023-03-18 | tdlib/td | -1 ~1 | +1 | -1 |
| [Layer 155](#layer-155) | 2023-03-12 | telegramdesktop/tdesktop | +1 ~1 | 0 | 0 |
| [Layer 154](#layer-154) | 2023-03-07 | telegramdesktop/tdesktop | +9 -1 ~4 | +4 ~3 | +6 |
| [Layer 153](#layer-153) | unknown | DrKLO/Telegram | +2 ~1 | +3 ~2 | +1 |
| [Layer 152](#layer-152) | 2023-02-02 | telegramdesktop/tdesktop | +20 -2 ~9 | +12 ~4 | +8 |
| [Layer 151](#layer-151) | 2022-12-26 | telegramdesktop/tdesktop | +4 -1 ~14 | +2 ~3 | 0 |
| [Layer 150](#layer-150) | 2022-12-04 | telegramdesktop/tdesktop | +5 ~5 | +7 ~3 | +2 |
| [Layer 149](#layer-149) | 2022-11-22 | telegramdesktop/tdesktop | +1 ~3 | +1 | 0 |
| [Layer 148](#layer-148) | 2022-11-01 | telegramdesktop/tdesktop | +18 ~12 | +12 ~15 | +4 |
| [Layer 147](#layer-147) | 2022-09-26 | tdlib/td | +1 -1 ~2 | 0 | +1 -1 |
| [Layer 146](#layer-146) | 2022-09-12 | telegramdesktop/tdesktop | +3 ~2 | +1 | +1 |
| [Layer 145](#layer-145) | 2022-09-02 | telegramdesktop/tdesktop | +31 ~11 | +8 -1 ~12 | +10 |
| [Layer 144](#layer-144) | 2022-08-03 | telegramdesktop/tdesktop | +13 ~5 | +3 -1 ~6 | +3 |
| [Layer 143](#layer-143) | 2022-06-08 | telegramdesktop/tdesktop | +4 ~12 | +8 ~7 | +2 |
| [Layer 142](#layer-142) | 2022-05-19 | telegramdesktop/tdesktop | ~1 | 0 | 0 |
| [Layer 141](#layer-141) | unknown | DrKLO/Telegram | 0 | 0 | 0 |
| [Layer 140](#layer-140) | 2022-04-07 | telegramdesktop/tdesktop | +28 ~7 | +15 ~1 | +12 |
| [Layer 139](#layer-139) | 2022-02-27 | telegramdesktop/tdesktop | +5 ~2 | +4 ~2 | +3 |
| [Layer 138](#layer-138) | 2022-01-28 | telegramdesktop/tdesktop | +3 -1 ~4 | +3 ~1 | +2 -1 |
| [Layer 137](#layer-137) | 2022-01-14 | telegramdesktop/tdesktop | ~1 | 0 | 0 |
| [Layer 136](#layer-136) | 2021-12-29 | telegramdesktop/tdesktop | +10 ~4 | +6 ~4 | +6 |
| [Layer 135](#layer-135) | 2021-11-26 | telegramdesktop/tdesktop | +11 ~12 | +7 -1 ~10 | +4 |
| [Layer 134](#layer-134) | 2021-10-29 | telegramdesktop/tdesktop | +8 -3 ~8 | +3 -1 ~8 | +4 -2 |
| [Layer 133](#layer-133) | 2021-09-17 | telegramdesktop/tdesktop | +4 ~128 | +1 ~38 | 0 |
| [Layer 132](#layer-132) | 2021-08-30 | telegramdesktop/tdesktop | +7 ~9 | +4 ~3 | +4 |
| [Layer 131](#layer-131) | 2021-07-13 | telegramdesktop/tdesktop | +4 ~3 | +3 ~1 | +1 |
| [Layer 130](#layer-130) | 2021-07-05 | telegramdesktop/tdesktop | +8 ~2 | +4 ~2 | +2 |
| [Layer 129](#layer-129) | 2021-06-09 | telegramdesktop/tdesktop | +3 ~7 | +2 ~3 | +2 |
| [Layer 128](#layer-128) | 2021-05-24 | telegramdesktop/tdesktop | +1 -1 ~9 | ~2 | +1 -1 |
| [Layer 127](#layer-127) | 2021-03-26 | tdlib/td | +3 -1 ~9 | +3 ~5 | -1 |
| [Layer 126](#layer-126) | 2021-03-20 | telegramdesktop/tdesktop | ~4 | ~2 | 0 |
| [Layer 125](#layer-125) | 2021-03-17 | telegramdesktop/tdesktop | +4 ~11 | +7 -1 ~5 | +3 |
| [Layer 124](#layer-124) | 2021-02-22 | telegramdesktop/tdesktop | +17 ~12 | +9 ~4 | +6 |
| [Layer 123](#layer-123) | 2021-02-12 | telegramdesktop/tdesktop | +6 -2 ~10 | +6 ~4 | +3 |
| [Layer 122](#layer-122) | 2020-12-22 | telegramdesktop/tdesktop | +22 ~9 | +10 | +6 |
| [Layer 121](#layer-121) | 2020-12-01 | telegramdesktop/tdesktop | +2 ~1 | 0 | 0 |
| [Layer 120](#layer-120) | 2020-10-30 | telegramdesktop/tdesktop | +6 -3 ~9 | +1 ~2 | 0 |
| [Layer 119](#layer-119) | 2020-09-29 | telegramdesktop/tdesktop | +13 -2 ~10 | +6 ~8 | +7 -1 |
| [Layer 118](#layer-118) | 2020-09-29 | telegramdesktop/tdesktop | +4 ~1 | +1 ~3 | +3 |
| [Layer 117](#layer-117) | 2020-08-11 | telegramdesktop/tdesktop | +1 ~8 | ~1 | 0 |
| [Layer 116](#layer-116) | 2020-07-25 | telegramdesktop/tdesktop | +6 ~7 | +4 ~1 | +5 |
| [Layer 115](#layer-115) | 2020-07-25 | telegramdesktop/tdesktop | +1 -4 ~1 | -1 | -2 |
| [Layer 114](#layer-114) | 2020-06-01 | telegramdesktop/tdesktop | +2 ~1 | +1 | +1 |
| [Layer 113](#layer-113) | 2020-04-30 | telegramdesktop/tdesktop | +2 -2 ~1 | +2 -1 ~1 | +1 -1 |
| [Layer 112](#layer-112) | 2020-04-21 | telegramdesktop/tdesktop | ~8 | +3 ~3 | 0 |
| [Layer 111](#layer-111) | 2020-03-27 | telegramdesktop/tdesktop | +17 ~4 | +6 | +9 |
| [Layer 110](#layer-110) | 2020-02-13 | tdlib/td | +4 -1 | +2 ~1 | +2 -1 |
| [Layer 109](#layer-109) | 2020-01-23 | telegramdesktop/tdesktop | +6 -3 ~4 | +1 -2 ~1 | +2 -2 |
| [Layer 108](#layer-108) | 2019-12-29 | telegramdesktop/tdesktop | +1 ~1 | 0 | +1 |
| [Layer 107](#layer-107) | 2019-12-29 | telegramdesktop/tdesktop | +18 ~3 | +7 ~2 | +7 |
| [Layer 106](#layer-106) | 2019-10-13 | telegramdesktop/tdesktop | +2 | +2 | +2 |
| [Layer 105](#layer-105) | 2019-09-05 | telegramdesktop/tdesktop | +12 ~7 | +11 ~6 | +4 |
| [Layer 104](#layer-104) | 2019-08-09 | telegramdesktop/tdesktop | +4 -2 ~7 | +1 -1 ~3 | -1 |
| [Layer 103](#layer-103) | 2019-07-15 | telegramdesktop/tdesktop | ~1 | ~1 | 0 |
| [Layer 102](#layer-102) | 2019-06-21 | telegramdesktop/tdesktop | +12 -7 ~5 | +8 -4 ~4 | +5 -4 |
| [Layer 101](#layer-101) | 2019-09-19 | tdlib/td | +5 -5 ~3 | +2 -3 | +2 -3 |
| [Layer 100](#layer-100) | 2019-05-27 | telegramdesktop/tdesktop | +19 -1 ~6 | +6 ~2 | +2 |
| [Layer 99](#layer-99) | 2019-04-25 | telegramdesktop/tdesktop | +7 ~12 | +2 ~3 | +3 |
| [Layer 98](#layer-98) | 2019-03-29 | telegramdesktop/tdesktop | +5 -2 ~13 | +1 ~2 | +1 |
| [Layer 97](#layer-97) | 2019-03-24 | telegramdesktop/tdesktop | +8 ~2 | +3 ~1 | +3 |
| [Layer 96](#layer-96) | 2019-03-24 | telegramdesktop/tdesktop | +2 ~1 | +2 ~2 | +2 |
| [Layer 95](#layer-95) | 2019-03-12 | telegramdesktop/tdesktop | +1 ~1 | +4 | +1 |
| [Layer 94](#layer-94) | unknown | DrKLO/Telegram | +1 | ~4 | +1 |
| [Layer 93](#layer-93) | 2019-01-17 | telegramdesktop/tdesktop | +10 -4 ~7 | +6 -4 ~4 | +4 -2 |
| [Layer 92](#layer-92) | 2019-01-17 | telegramdesktop/tdesktop | +1 ~1 | 0 | 0 |
| [Layer 91](#layer-91) | 2018-12-21 | telegramdesktop/tdesktop | +9 ~5 | +5 -1 ~3 | +6 |
| [Layer 90](#layer-90) | 2018-12-17 | telegramdesktop/tdesktop | +9 -1 ~3 | +4 -2 | +2 |
| [Layer 89](#layer-89) | 2018-11-20 | telegramdesktop/tdesktop | +4 ~3 | +6 | +2 |
| [Layer 88](#layer-88) | 2018-11-16 | telegramdesktop/tdesktop | +22 -2 ~10 | 0 | +6 |
| [Layer 87](#layer-87) | 2018-11-16 | telegramdesktop/tdesktop | +4 ~6 | +3 ~1 | 0 |
| [Layer 86](#layer-86) | 2018-08-20 | telegramdesktop/tdesktop | ~2 | 0 | 0 |
| [Layer 85](#layer-85) | 2018-08-20 | telegramdesktop/tdesktop | +7 ~10 | +1 ~3 | +2 |
| [Layer 84](#layer-84) | 2018-08-11 | telegramdesktop/tdesktop | +3 -1 ~1 | ~4 | +1 |
| [Layer 83](#layer-83) | 2018-08-04 | telegramdesktop/tdesktop | +7 -1 ~4 | +1 ~1 | +3 |
| [Layer 82](#layer-82) | 2018-06-27 | telegramdesktop/tdesktop | +4 ~9 | +3 ~1 | 0 |
| [Layer 81](#layer-81) | 2018-06-24 | telegramdesktop/tdesktop | +8 -2 ~2 | +7 -1 | +2 |
| [Layer 80](#layer-80) | 2018-06-03 | telegramdesktop/tdesktop | +34 ~6 | +14 -1 | +14 |
| [Layer 79](#layer-79) | 2018-05-30 | telegramdesktop/tdesktop | +2 -6 ~5 | -1 ~4 | -2 |
| [Layer 78](#layer-78) | 2018-05-18 | telegramdesktop/tdesktop | +9 -12 ~4 | +2 -6 ~2 | +4 -4 |
| [Layer 77](#layer-77) | 2018-03-06 | telegramdesktop/tdesktop | +11 ~1 | +6 -1 ~1 | +4 |
| [Layer 76](#layer-76) | 2018-03-08 | telegramdesktop/tdesktop | +12 -13 ~19 | +8 -7 ~10 | +5 -6 |
| [Layer 75](#layer-75) | 2018-02-08 | telegramdesktop/tdesktop | +13 ~3 | +6 ~4 | +6 |
| [Layer 74](#layer-74) | 2018-02-08 | telegramdesktop/tdesktop | ~4 | ~3 | 0 |
| [Layer 73](#layer-73) | 2017-12-05 | telegramdesktop/tdesktop | +1 ~6 | +2 ~1 | +1 |
| [Layer 72](#layer-72) | 2017-11-20 | telegramdesktop/tdesktop | +17 -1 ~9 | +5 ~4 | +2 |
| [Layer 71](#layer-71) | 2017-08-25 | telegramdesktop/tdesktop | +7 ~5 | +6 ~3 | +1 |
| [Layer 70](#layer-70) | 2017-07-23 | telegramdesktop/tdesktop | +2 -1 ~11 | +2 ~1 | +1 |
| [Layer 69](#layer-69) | unknown | DrKLO/Telegram | +1 ~1 | 0 | +1 |
| [Layer 68](#layer-68) | 2017-06-29 | telegramdesktop/tdesktop | +25 -6 ~7 | +5 -1 ~4 | +6 -1 |
| [Layer 67](#layer-67) | 2017-06-29 | telegramdesktop/tdesktop | +9 ~1 | +6 ~1 | +5 |
| [Layer 66](#layer-66) | 2017-04-21 | telegramdesktop/tdesktop | +10 ~3 | +3 | +3 |
| [Layer 65](#layer-65) | 2017-03-31 | telegramdesktop/tdesktop | +13 -2 | +8 ~1 | +5 -1 |
| [Layer 64](#layer-64) | unknown | DrKLO/Telegram | +28 | +15 | +19 |
| [Layer 63](#layer-63) | unknown | DrKLO/Telegram | ~1 | 0 | 0 |
| [Layer 62](#layer-62) | 2017-03-16 | telegramdesktop/tdesktop | +5 | +2 ~1 | +1 |
| [Layer 61](#layer-61) | 2016-12-30 | telegramdesktop/tdesktop | +6 ~4 | +3 ~1 | +1 |
| [Layer 60](#layer-60) | unknown | DrKLO/Telegram | +3 ~1 | 0 | 0 |
| [Layer 59](#layer-59) | 2016-12-30 | telegramdesktop/tdesktop | +34 ~2 | +1 | +4 |
| [Layer 58](#layer-58) | 2016-12-30 | telegramdesktop/tdesktop | +3 -2 ~3 | +3 ~3 | 0 |
| [Layer 57](#layer-57) | 2016-09-30 | telegramdesktop/tdesktop | +11 ~4 | +2 ~3 | +4 |
| [Layer 56](#layer-56) | 2016-09-19 | telegramdesktop/tdesktop | +7 -2 ~11 | +5 -2 ~10 | +2 -1 |
| [Layer 55](#layer-55) | 2016-08-12 | telegramdesktop/tdesktop | +4 ~4 | +1 -1 | 0 |
| [Layer 54](#layer-54) | 2016-07-28 | telegramdesktop/tdesktop | +10 ~7 | +10 -1 ~2 | +5 |
| [Layer 53](#layer-53) | 2016-06-14 | telegramdesktop/tdesktop | +6 -4 ~11 | +2 -3 ~13 | +1 -1 |
| [Layer 52](#layer-52) | 2016-04-29 | telegramdesktop/tdesktop | +12 ~1 | +3 | +5 |
| [Layer 51](#layer-51) | 2016-04-08 | telegramdesktop/tdesktop | +22 -3 ~8 | +5 -2 ~2 | +4 -1 |
| [Layer 50](#layer-50) | 2016-03-14 | telegramdesktop/tdesktop | +7 -2 ~1 | +2 -2 ~2 | +2 -1 |
| [Layer 49](#layer-49) | 2016-03-11 | telegramdesktop/tdesktop | +3 -1 ~6 | +3 ~1 | +1 |
| [Layer 48](#layer-48) | 2016-02-22 | telegramdesktop/tdesktop | +4 ~10 | +4 ~4 | +3 |
| [Layer 47](#layer-47) | 2016-02-12 | telegramdesktop/tdesktop | -9 | 0 | -2 |
| [Layer 46](#layer-46) | 2016-02-12 | telegramdesktop/tdesktop | +5 -12 ~3 | +1 -1 ~2 | -4 |
| [Layer 45](#layer-45) | 2016-01-01 | telegramdesktop/tdesktop | +10 -5 ~6 | +3 -2 | +4 -2 |
| [Layer 44](#layer-44) | 2015-12-28 | telegramdesktop/tdesktop | +13 ~7 | +6 | +6 |
| [Layer 43](#layer-43) | 2015-12-02 | telegramdesktop/tdesktop | +8 ~1 | +3 ~1 | +2 |
| [Layer 42](#layer-42) | 2015-11-19 | telegramdesktop/tdesktop | ~1 | ~2 | 0 |
| [Layer 41](#layer-41) | 2015-11-13 | telegramdesktop/tdesktop | +3 ~6 | +2 ~2 | 0 |
| [Layer 40](#layer-40) | 2015-10-29 | telegramdesktop/tdesktop | +4 ~1 | +2 ~2 | 0 |
| [Layer 39](#layer-39) | unknown | DrKLO/Telegram | 0 | 0 | 0 |
| [Layer 38](#layer-38) | 2015-09-21 | telegramdesktop/tdesktop | +40 -1 ~8 | +27 ~5 | +11 -1 |
| [Layer 37](#layer-37) | 2015-09-10 | telegramdesktop/tdesktop | ~3 | +1 | 0 |
| [Layer 36](#layer-36) | 2015-08-30 | telegramdesktop/tdesktop | +1 -2 ~3 | ~1 | -1 |
| [Layer 35](#layer-35) | unknown | DrKLO/Telegram | ~1 | 0 | 0 |
| [Layer 34](#layer-34) | 2015-08-14 | telegramdesktop/tdesktop | +11 -1 ~4 | ~1 | +1 -1 |
| [Layer 33](#layer-33) | 2015-08-12 | telegramdesktop/tdesktop | +5 -4 ~3 | +1 ~1 | +1 |
| [Layer 32](#layer-32) | 2015-06-28 | telegramdesktop/tdesktop | ~3 | ~1 | 0 |
| [Layer 31](#layer-31) | 2015-06-22 | telegramdesktop/tdesktop | +9 -5 ~4 | +1 ~2 | +5 |
| [Layer 30](#layer-30) | unknown | DrKLO/Telegram | ~1 | 0 | 0 |
| [Layer 29](#layer-29) | 2015-05-11 | telegramdesktop/tdesktop | +5 ~2 | +3 | +3 |
| [Layer 28](#layer-28) | 2015-04-30 | telegramdesktop/tdesktop | +9 -1 ~15 | +4 ~1 | +3 |
| [Layer 27](#layer-27) | 2015-04-07 | telegramdesktop/tdesktop | +5 | +6 | +4 |
| [Layer 26](#layer-26) | unknown | DrKLO/Telegram | +7 -4 ~3 | +3 ~8 | +3 -2 |
| [Layer 25](#layer-25) | 2015-03-19 | telegramdesktop/tdesktop | -1 ~4 | ~2 | 0 |
| [Layer 24](#layer-24) | unknown | DrKLO/Telegram | +8 -6 ~19 | +1 ~4 | +2 -2 |
| [Layer 23](#layer-23) | unknown | DrKLO/Telegram | +1 ~1 | 0 | +1 |
| [Layer 22](#layer-22) | 2015-01-02 | telegramdesktop/tdesktop | +11 ~3 | +3 | +4 |
| [Layer 21](#layer-21) | unknown | DrKLO/Telegram | 0 | 0 | 0 |
| [Layer 20](#layer-20) | 2014-12-03 | telegramdesktop/tdesktop | +2 | +3 | +1 |
| [Layer 19](#layer-19) | 2014-11-15 | telegramdesktop/tdesktop | +20 ~1 | +5 | +6 |
| [Layer 18](#layer-18) | 2014-10-22 | telegramdesktop/tdesktop | +3 ~6 | +4 -1 | +2 |
| [Layer 17](#layer-17) | unknown | DrKLO/Telegram | +10 ~5 | +2 -1 ~2 | +1 |
| [Layer 16](#layer-16) | unknown | DrKLO/Telegram | +1 | +1 -1 | 0 |
| [Layer 15](#layer-15) | 2014-07-04 | telegramdesktop/tdesktop | +1 | 0 | 0 |
| [Layer 14](#layer-14) | 2014-05-30 | telegramdesktop/tdesktop | +6 ~1 | +1 -1 | +1 |
| [Layer 13](#layer-13) | unknown | DrKLO/Telegram | ~6 | +1 -1 | 0 |
| [Layer 12](#layer-12) | unknown | DrKLO/Telegram | +1 ~2 | +2 -1 | +1 |
| [Layer 11](#layer-11) | unknown | DrKLO/Telegram | ~2 | +1 -1 | 0 |
| [Layer 10](#layer-10) | unknown | DrKLO/Telegram | +20 | +1 -1 | +4 |
| [Layer 9](#layer-9) | unknown | DrKLO/Telegram | +2 | +3 -1 | 0 |
| [Layer 8](#layer-8) | unknown | DrKLO/Telegram | +22 ~3 | +12 -1 ~1 | +7 |
| [Layer 7](#layer-7) | unknown | DrKLO/Telegram | +1 -1 | +1 | -1 |
| [Layer 6](#layer-6) | unknown | DrKLO/Telegram | +1 | -1 | +1 |
| [Layer 5](#layer-5) | unknown | DrKLO/Telegram | 0 | +1 ~2 | 0 |
| [Layer 4](#layer-4) | unknown | DrKLO/Telegram | 0 | -1 | 0 |
| [Layer 3](#layer-3) | unknown | DrKLO/Telegram | +3 | +1 -1 | 0 |
| [Layer 2](#layer-2) | unknown | DrKLO/Telegram | ~4 | +2 -1 | 0 |
| [Layer 1](#layer-1) | unknown | DrKLO/Telegram | +187 | +66 | +78 |

## Layer 238

2026-12-09 , [tdlib/td@48b4c4b1](https://raw.githubusercontent.com/tdlib/td/48b4c4b1aaa24244f6a1795a39c9d33c2e73b06b/td/generate/scheme/telegram_api.tl) , compared with layer 237

The two layers come from different sources ( telegramdesktop/tdesktop and tdlib/td ) , only their API declarations are compared and a few of the differences can be specific to the client and not to the layer

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 2 | 3 |
| Methods | 0 | 6 | 0 |
| Types | 0 | 2 |  |

**Removed constructors** : `account.simBindChallenge` , `null`

**Changed constructors**

* `authorization` : removed `sim_bind_primary:flags.6?true`
* `updateChannelTooLong` : id `0f4e4e5a` → `97926e24` , added `last_message:flags.2?Message`
* `walletStakingInfo` : id `77f36bf3` → `d90a0d4a` , added `daily_profit:flags.2?long` , added `monthly_profit:flags.3?long` , added `earned_total:flags.4?long`

**Removed methods** : `account.confirmSimBind` , `account.confirmSimBindOutbound` , `account.getSimBindState` , `account.reportSimState` , `account.requestSimBind` , `account.requestSimBindOutbound`

**Removed types** : `Null` , `account.SimBindChallenge`

## Layer 237

2026-12-07 , [telegramdesktop/tdesktop@0828b3c1](https://raw.githubusercontent.com/telegramdesktop/tdesktop/0828b3c121778001ff9402e18473d1d5f9d8d20d/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 236

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 13 | 0 | 3 |
| Methods | 14 | 0 | 1 |
| Types | 10 | 0 |  |

**Added constructors** : `account.simBindChallenge` , `account.simBindState` , `feed.hiddenChannel` , `feed.hiddenChannels` , `feedSettings` , `feedSourcesSettings` , `inputFeedPost` , `inputFeedPostText` , `inputSimBindDiagnosticEvent` , `inputSimBindDiagnosticSubscription` , `inputSimInfo` , `updateForYouSettings` , `updateSimBindState`

**Changed constructors**

* `authorization` : added `sim_bind_primary:flags.6?true`
* `feed.feedMessages` : id `dcf754b9` → `b5704d14` , added `settings:FeedSettings`
* `feed.feedMessagesNotModified` : id `db1a3503` → `c7a196e2` , added `settings:FeedSettings`

**Added methods** : `account.confirmSimBind` , `account.confirmSimBindOutbound` , `account.getSimBindState` , `account.reportSimBindDiagnostics` , `account.reportSimState` , `account.requestSimBind` , `account.requestSimBindOutbound` , `feed.getHiddenChannels` , `feed.getSettings` , `feed.setChannelHidden` , `feed.setExpandedView` , `feed.setForYouSettings` , `feed.setSelectedTab` , `feed.translatePosts`

**Changed methods**

* `feed.getFeed` : id `7e76d7d3` → `9be28f71` , added `settings:flags.4?FeedSourcesSettings`

**Added types** : `FeedSettings` , `FeedSourcesSettings` , `InputFeedPost` , `InputSimBindDiagnosticEvent` , `InputSimBindDiagnosticSubscription` , `InputSimInfo` , `account.SimBindChallenge` , `account.SimBindState` , `feed.HiddenChannel` , `feed.HiddenChannels`

## Layer 236

2026-12-03 , [telegramdesktop/tdesktop@69d6e8ce](https://raw.githubusercontent.com/telegramdesktop/tdesktop/69d6e8cecd1ce6f8c8064e7805009fdf9c8bbd03/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 235

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 6 | 0 | 1 |
| Methods | 4 | 0 | 0 |
| Types | 3 | 0 |  |

**Added constructors** : `walletStakingActionDeposit` , `walletStakingActionWithdraw` , `walletStakingActionWithdrawPending` , `walletStakingInfo` , `walletStakingPrepared` , `walletTransactionPeerStaking`

**Changed constructors**

* `messages.sponsoredMessages` : id `ffda656d` → `9aa4ce9f` , added `first_after_posts:flags.3?int`

**Added methods** : `feed.getSponsoredMessages` , `wallet.getStakingInfo` , `wallet.stake` , `wallet.unstake`

**Added types** : `WalletStakingAction` , `wallet.StakingInfo` , `wallet.StakingPrepared`

## Layer 235

2026-12-03 , [telegramdesktop/tdesktop@38dc2f5b](https://raw.githubusercontent.com/telegramdesktop/tdesktop/38dc2f5bb8ddbf4ff94bbbab86147df1b642a581/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 234

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 17 | 0 | 5 |
| Methods | 17 | 0 | 1 |
| Types | 9 | 0 |  |

**Added constructors** : `botProfileWidget` , `feed.feedMessages` , `feed.feedMessagesNotModified` , `feed.forYouFeed` , `feed.interestCategories` , `feed.interestCategoriesNotModified` , `feed.interestCategory` , `feedItemInterestCategories` , `feedItemMessage` , `feedItemMessageGroup` , `feedPosition` , `inputFeedEvent` , `updateBotProfileWidget` , `updateBotProfileWidgetData` , `updateBotProfileWidgetQuery` , `updateReadFeed` , `voipModel`

**Changed constructors**

* `dialog` : added `spam:flags.7?true`
* `inputMessageReadMetric` : id `402b4495` → `ea8fc40d` , added `flags:#` , added `recommendation_id:flags.0?long` , added `recommendation_rank:flags.1?int` , added `recommendation_role:flags.2?string` , added `surface:flags.3?string` , added `event_time:flags.4?int`
* `peerSettings` : added `spam:flags.21?true`
* `starGift` : added `new:flags.14?true`
* `userFull` : id `b90c2afd` → `12c774ad` , added `bot_profile_widget:flags2.28?BotProfileWidget`

**Added methods** : `bots.editProfileWidgetChatData` , `bots.editProfileWidgetData` , `bots.getProfileWidgetPublicData` , `bots.getProfileWidgetQueryAnswer` , `bots.setBotSettings` , `channels.editChannelNews` , `feed.dislikePost` , `feed.getFeed` , `feed.getForYou` , `feed.getInterestCategories` , `feed.likePost` , `feed.readFeed` , `feed.setInterestCategories` , `messages.getVoipModels` , `messages.reportFeedEvents` , `messages.reportNotSpam` , `payments.getResaleStarGiftsMerged`

**Changed methods**

* `channels.joinChannel` : id `7f6a1e22` → `416cb50c` , added `flags:#` , added `for_news:flags.0?true`

**Added types** : `BotProfileWidget` , `FeedItem` , `FeedPosition` , `InputFeedEvent` , `VoipModel` , `feed.FeedMessages` , `feed.ForYouFeed` , `feed.InterestCategories` , `feed.InterestCategory`

## Layer 234

2026-11-22 , [telegramdesktop/tdesktop@cfcbbde7](https://raw.githubusercontent.com/telegramdesktop/tdesktop/cfcbbde709c87f4043b2cd12c4a758b592bb801e/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 233

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 18 | 0 | 18 |
| Methods | 11 | 0 | 2 |
| Types | 7 | 0 |  |

**Added constructors** : `inputAiComposeStyle` , `messageActionBotInvite` , `messageActionStarGiftOnchainOffer` , `payments.starGiftOnchainFixedSalePayload` , `payments.starGiftOnchainOfferTx` , `payments.starGiftOnchainOfferTxInitState` , `payments.starGiftOnchainOfferTxMessage` , `payments.starGiftOnchainSalePayload` , `transcriptionModel` , `walletOnchainGiftActionBuy` , `walletOnchainGiftActionChangePrice` , `walletOnchainGiftActionDelist` , `walletOnchainGiftActionOfferAccept` , `walletOnchainGiftActionOfferCancel` , `walletOnchainGiftActionOfferCreate` , `walletOnchainGiftActionOfferDecline` , `walletOnchainGiftActionOfferExpire` , `walletTransactionPeerOnchainGift`

**Changed constructors**

* `communityFull` : id `cbb7a507` → `706702fb` , added `notify_settings:flags.3?PeerNotifySettings`
* `config` : added `fpnv_allowed:flags.17?true`
* `draftMessage` : id `60fe3294` → `9cb1d4fa` , added `ai_style:flags.10?InputAiComposeStyle`
* `draftMessageEmpty` : id `1b0c841a` → `22c44bc8` , added `ai_style:flags.1?InputAiComposeStyle`
* `messageActionGramTransfer` : id `9329ea33` → `34f87469` , added `onramp_provider_name:flags.2?string`
* `messages.dialogs` : id `15ba6c40` → `2dfdd993` , added `flags:#` , added `topics:flags.0?Vector<ForumTopic>`
* `messages.dialogsSlice` : id `71e094f3` → `d1747044` , added `flags:#` , added `topics:flags.0?Vector<ForumTopic>`
* `messages.forumTopics` : id `367617d3` → `a9ce6e95` , added `top_icons:flags.1?Vector<long>`
* `messages.peerDialogs` : id `3371c354` → `a749f3e5` , added `flags:#` , added `topics:flags.0?Vector<ForumTopic>`
* `pageBlockBlockquoteBlocks` : id `0e6e47c4` → `2613f896` , added `flags:#` , added `collapsed:flags.0?true`
* `peerSettings` : id `f47741f7` → `2441c84b` , added `bot_inviter_id:flags.19?long` , added `bot_owner_id:flags.20?long`
* `starGiftUnique` : id `85f0a9cd` → `87214192` , added `onchain_sale:flags.17?true` , added `fixed_sale:flags.19?true` , added `my_sale:flags.21?true` , added `offer_min_amount:flags.18?long` , added `fee_bps:flags.20?int`
* `updateChannelTooLong` : id `108d941f` → `0f4e4e5a` , added `last_msg_id:flags.1?int` , added `last_msg_date:flags.1?int`
* `updates.channelDifference` : id `2064674e` → `d29de13d` , added `topics:flags.2?Vector<ForumTopic>`
* `updates.channelDifferenceTooLong` : id `a4bcc6fe` → `15b37781` , added `topics:flags.2?Vector<ForumTopic>`
* `updates.difference` : id `00f49ca0` → `b78fca40` , added `flags:#` , added `topics:flags.0?Vector<ForumTopic>`
* `updates.differenceSlice` : id `a8fb1981` → `07c52f53` , added `flags:#` , added `topics:flags.0?Vector<ForumTopic>`
* `walletTransaction` : added `suspected_spam:flags.8?true`

**Added methods** : `aicompose.setChatStyle` , `messages.getTranscriptionModels` , `messages.inviteUsersToBot` , `payments.acceptStarGiftOnchainOffer` , `payments.buyStarGiftOnchain` , `payments.cancelStarGiftOnchainOffer` , `payments.cancelStarGiftOnchainSale` , `payments.declineStarGiftOnchainOffer` , `payments.sendStarGiftOnchainOffer` , `payments.updateStarGiftOnchainPrice` , `payments.withdrawStarsRevenueToWallet`

**Changed methods**

* `messages.getForumTopics` : id `3ba47bff` → `c68c219a` , added `icon_emoji_id:flags.1?long` , added `closed:flags.2?Bool`
* `payments.getResaleStarGifts` : added `ton_only:flags.6?true` , added `fragment_only:flags.7?true`

**Added types** : `InputAiComposeStyle` , `TranscriptionModel` , `WalletOnchainGiftAction` , `payments.StarGiftOnchainOfferTx` , `payments.StarGiftOnchainOfferTxInitState` , `payments.StarGiftOnchainOfferTxMessage` , `payments.StarGiftOnchainSalePayload`

## Layer 233

2026-11-05 , [telegramdesktop/tdesktop@a6df181a](https://raw.githubusercontent.com/telegramdesktop/tdesktop/a6df181ac41763a9ff9edae264dad407fb1c35ec/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 232

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 19 | 0 | 2 |
| Methods | 8 | 0 | 1 |
| Types | 4 | 0 |  |

**Added constructors** : `botInlineMessageWidget` , `inputBotInlineMessageWidget` , `inputBotInlineMessageWidgetId` , `inputMediaWidget` , `inputMediaWidgetId` , `messageMediaWidget` , `messages.botWidgetQueryAnswer` , `messages.widgetPublicData` , `messages.widgetPublicDataNotModified` , `updateBotWidgetCopyQuery` , `updateBotWidgetQuery` , `updateEditForumTopic` , `updateInlineBotWidgetQuery` , `updateMessageWidgetData` , `updateTranscribedAudioFile` , `userWallet` , `widgetQueryTypeData` , `widgetQueryTypeSentTransaction` , `widgetQueryTypeSignData`

**Changed constructors**

* `channel` : added `forum_sidebar:flags2.23?true`
* `user` : added `bot_forum_sidebar:flags2.22?true`

**Added methods** : `messages.editInlineBotMessageWidgetData` , `messages.editMessageWidgetData` , `messages.editWidgetData` , `messages.getBotWidgetQueryAnswer` , `messages.getTranscriptionLangs` , `messages.getWidgetPublicData` , `messages.setBotWidgetQueryAnswer` , `messages.transcribeAudioFile`

**Changed methods**

* `channels.toggleForum` : id `3ff75734` → `a2952b54` , added `sidebar:Bool`

**Added types** : `UserWallet` , `WidgetQueryType` , `messages.BotWidgetQueryAnswer` , `messages.WidgetPublicData`

## Layer 232

2026-10-20 , [telegramdesktop/tdesktop@850fb90e](https://raw.githubusercontent.com/telegramdesktop/tdesktop/850fb90eb6db96c124b6da1349060f9ed00f4fe4/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 231

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 15 | 0 | 6 |
| Methods | 9 | 0 | 1 |
| Types | 8 | 0 |  |

**Added constructors** : `exportedNoPaidMessagesToken` , `inputShareThemeGift` , `inputWalletCardSticker` , `messageActionNoPaidMessagesTokenUsed` , `payments.starGiftDepositPayload` , `shareThemeBackdropOption` , `shareThemeBackdrops` , `shareThemeBackdropsNotModified` , `shareThemeDefault` , `shareThemeEmojiBackdrop` , `shareThemeGift` , `wallet.card` , `wallet.cardSticker` , `walletTransactionPeerChannel` , `walletTransactionPeerTelegramGift`

**Changed constructors**

* `channel` : id `d49f34c6` → `7ad15240` , added `in_news:flags2.21?true` , added `pinned_msg_id:flags2.22?int`
* `channelFull` : id `a04e8d3a` → `c4c4dd40` , added `share_theme:flags2.25?ShareTheme`
* `inputReplyToMessage` : id `3bd4b7c2` → `75c1ad70` , added `quote_rich:flags.8?Vector<RichText>`
* `messageReplyHeader` : id `1b97dd66` → `ddb5ab75` , added `quote_rich:flags.14?Vector<RichText>`
* `userFull` : id `06cbe645` → `b90c2afd` , added `wallet_card:flags2.19?wallet.Card` , added `share_theme:flags2.27?ShareTheme`
* `wallet.nftItem` : id `3441fd1c` → `173dfaf3` , added `gift:flags.9?StarGift`

**Added methods** : `contacts.exportNoPaidMessagesToken` , `contacts.importNoPaidMessagesToken` , `messages.getShareThemeBackdrops` , `messages.setShareTheme` , `payments.deleteStarGift` , `payments.depositStarGift` , `payments.displayStarGift` , `payments.withdrawStarGift` , `wallet.setCardStickers`

**Changed methods**

* `payments.getStarGiftWithdrawalUrl` : id `d06e93a8` → `c8ca817b` , added `flags:#` , added `tmp_password:bytes` , removed `password:InputCheckPasswordSRP`

**Added types** : `ExportedNoPaidMessagesToken` , `InputWalletCardSticker` , `ShareTheme` , `ShareThemeBackdropOption` , `ShareThemeBackdrops` , `payments.StarGiftDepositPayload` , `wallet.Card` , `wallet.CardSticker`

## Layer 231

2026-10-17 , [telegramdesktop/tdesktop@91ed9dbf](https://raw.githubusercontent.com/telegramdesktop/tdesktop/91ed9dbf2004ed5531a94ecc4fe5751e008dc8ed/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 230

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 0 | 1 |
| Methods | 0 | 0 | 1 |
| Types | 1 | 0 |  |

**Added constructors** : `inputTonConnectOauthSession`

**Changed constructors**

* `urlAuthResultRequest` : id `3cd623ec` → `bdca6167` , added `request_wallet:flags.8?true` , added `tc_session_id:flags.9?long` , added `tc_client_id:flags.10?string`

**Changed methods**

* `messages.acceptUrlAuth` : id `67a3f0de` → `18dd4e92` , added `tonconnect_session:flags.5?InputTonConnectOauthSession`

**Added types** : `InputTonConnectOauthSession`

## Layer 230

2026-10-08 , [telegramdesktop/tdesktop@d36272b1](https://raw.githubusercontent.com/telegramdesktop/tdesktop/d36272b193057a114ef3a9fe7f15a8f8b587c489/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 229

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 47 | 1 | 3 |
| Methods | 37 | 0 | 3 |
| Types | 33 | 0 |  |

**Added constructors** : `currencyRate` , `inputWalletImported` , `inputWalletNew` , `messageActionGramTransfer` , `messageActionWalletTonConnectRequest` , `messageEntityTonAddress` , `onrampAvailability` , `onrampLimits` , `onrampMethodAvailability` , `onrampProviderInfo` , `onrampQuote` , `onrampSession` , `payments.currencyRates` , `textTonAddress` , `tonConnectManifest` , `tonConnectNextEventId` , `tonConnectRequest` , `tonConnectSession` , `toncenter.apiResponse` , `toncenter.streamingUrl` , `updateSentWalletTransaction` , `updateWalletGaslessInfo` , `updateWalletState` , `updateWalletTonConnectPendingDisconnect` , `updateWalletTonConnectSession` , `wallet.encryptedSecretPhrasePart` , `wallet.existingBalance` , `wallet.holderDc` , `wallet.nftAttribute` , `wallet.nftItem` , `wallet.nftItems` , `wallet.proofChallenge` , `wallet.secretPhraseParts` , `wallet.tonConnectChallenge` , `wallet.tonConnectPending` , `wallet.tonConnectSessions` , `wallet.transactions` , `wallet.userAddresses` , `walletOwnershipProof` , `walletState` , `walletStateEmpty` , `walletTransaction` , `walletTransactionPeerAddress` , `walletTransactionPeerOnramp` , `walletTransactionPeerUnsupported` , `walletTransactionPeerUser` , `walletUserAddress`

**Removed constructors** : `inputPasskeyCredentialFirebasePNV`

**Changed constructors**

* `botVerification` : id `f93cd45c` → `f72e0ed9` , `description` from `string` to `TextWithEntities`
* `botVerifierSettings` : id `b0cd6617` → `a12aefff` , `custom_description` from `flags.0?string` to `flags.0?TextWithEntities`
* `username` : added `deletable:flags.2?true` , added `expired:flags.3?true`

**Added methods** : `auth.cancelWebTokenAuthorization` , `bots.addUsername` , `bots.removeUsername` , `payments.createOnrampSession` , `payments.getCurrencyRates` , `payments.getOnrampAvailability` , `payments.getOnrampBaseCurrencies` , `payments.getOnrampLimits` , `payments.getOnrampProviders` , `payments.getOnrampQuote` , `toncenter.getStreamingUrl` , `toncenter.performApiRequest` , `wallet.disableBackup` , `wallet.enableBackup` , `wallet.exportSecretPhrase` , `wallet.fetchEncryptedSecretPhrasePart` , `wallet.getBackupHolderDcs` , `wallet.getExistingWaltBalance` , `wallet.getGaslessInfo` , `wallet.getNfts` , `wallet.getProofChallenge` , `wallet.getState` , `wallet.getTransactions` , `wallet.getTransactionsByIDs` , `wallet.getTransactionsByMsgHash` , `wallet.getUserAddresses` , `wallet.replaceWallet` , `wallet.sendTransfer` , `wallet.tonConnectClaimRequest` , `wallet.tonConnectCloseSession` , `wallet.tonConnectCreateSession` , `wallet.tonConnectGetPending` , `wallet.tonConnectGetSessions` , `wallet.tonConnectNextEventId` , `wallet.tonConnectRegisterKey` , `wallet.tonConnectSubmitConnectResult` , `wallet.tonConnectSubmitResponse`

**Changed methods**

* `auth.initFirebasePnvLogin` : id `777df37a` → `644f15c0` , added `flags:#` , added `except_ids:flags.0?Vector<long>`
* `bots.checkUsername` : id `87f2219b` → `e3ac4c61` , added `flags:#` , added `additional:flags.0?true`
* `bots.setCustomVerification` : id `8b89dfbd` → `f4946757` , `custom_description` from `flags.2?string` to `flags.2?TextWithEntities`

**Added types** : `CurrencyRate` , `InputWalletReplacement` , `OnrampAvailability` , `OnrampLimits` , `OnrampMethodAvailability` , `OnrampProviderInfo` , `OnrampQuote` , `OnrampSession` , `TonConnectManifest` , `TonConnectNextEventId` , `TonConnectRequest` , `TonConnectSession` , `WalletOwnershipProof` , `WalletState` , `WalletTransaction` , `WalletTransactionPeer` , `WalletUserAddress` , `payments.CurrencyRates` , `toncenter.ApiResponse` , `toncenter.StreamingUrl` , `wallet.EncryptedSecretPhrasePart` , `wallet.ExistingBalance` , `wallet.HolderDc` , `wallet.NftAttribute` , `wallet.NftItem` , `wallet.NftItems` , `wallet.ProofChallenge` , `wallet.SecretPhraseParts` , `wallet.TonConnectChallenge` , `wallet.TonConnectPending` , `wallet.TonConnectSessions` , `wallet.Transactions` , `wallet.UserAddresses`

## Layer 229

2026-08-22 , [telegramdesktop/tdesktop@11d18d82](https://raw.githubusercontent.com/telegramdesktop/tdesktop/11d18d829b25d583f2e3058663b522a528fde51a/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 228

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 32 | 17 | 14 |
| Methods | 7 | 0 | 3 |
| Types | 8 | 0 |  |

**Added constructors** : `auth.firebasePnvIntent` , `buttonTypeDefault` , `buttonTypeRequestGeoLocation` , `buttonTypeRequestPeer` , `buttonTypeRequestPhone` , `buttonTypeRequestPoll` , `buttonTypeSimpleWebView` , `ephemeral.welcomeMessages` , `ephemeral.welcomeMessagesNotModified` , `inlineButtonTypeBuy` , `inlineButtonTypeCallback` , `inlineButtonTypeCopy` , `inlineButtonTypeDisabled` , `inlineButtonTypeGame` , `inlineButtonTypeSwitchInline` , `inlineButtonTypeUrl` , `inlineButtonTypeUrlAuth` , `inlineButtonTypeUserProfile` , `inlineButtonTypeWebView` , `inputButtonTypeRequestPeer` , `inputInlineButtonTypeUrlAuth` , `inputInlineButtonTypeUserProfile` , `keyboardInlineButton` , `keyboardInlineButtonRow` , `messageActionChatJoinedViaCommunity` , `pageBlockButtonRow` , `pageBlockDocument` , `pageButton` , `richButtonStyle` , `sendMessageStopDraftAction` , `textButton` , `updateEphemeralBotCallbackQuery`

**Removed constructors** : `inputKeyboardButtonRequestPeer` , `inputKeyboardButtonUrlAuth` , `inputKeyboardButtonUserProfile` , `keyboardButtonBuy` , `keyboardButtonCallback` , `keyboardButtonCopy` , `keyboardButtonGame` , `keyboardButtonRequestGeoLocation` , `keyboardButtonRequestPeer` , `keyboardButtonRequestPhone` , `keyboardButtonRequestPoll` , `keyboardButtonSimpleWebView` , `keyboardButtonSwitchInline` , `keyboardButtonUrl` , `keyboardButtonUrlAuth` , `keyboardButtonUserProfile` , `keyboardButtonWebView`

**Changed constructors**

* `channelFull` : added `has_welcome_messages:flags2.24?true`
* `chatAdminRights` : added `manage_welcome_messages:flags.20?true`
* `chatFull` : added `has_welcome_messages:flags.21?true`
* `ephemeralMessage` : id `d9c6dc1a` → `dd27bee9` , added `welcome_template:flags.5?true` , added `invert_media:flags.7?true` , added `noforwards:flags.12?true` , added `rich_message:flags.8?RichMessage` , added `chat_instance:flags.10?long` , added `anchor_msg_id:flags.11?int` , `peer_id` from `Peer` to `flags.9?Peer`
* `inputInvoiceStarGiftResale` : id `c39f5324` → `e9b0c658` , added `show_name:flags.2?true` , added `message:flags.1?TextWithEntities`
* `inputSendMessageRichMessageDraftAction` : id `e2b23b51` → `a937c7be` , added `flags:#` , added `can_stop:flags.0?true` , added `keep_on_stop:flags.1?true`
* `keyboardButton` : id `7d170cff` → `2f67a72f` , added `type:ButtonType`
* `messageActionStarGiftUnique` : id `e6c31522` → `7e1c1187` , added `name_hidden:flags.17?true` , added `message:flags.18?TextWithEntities`
* `pageBlockBlockquote` : id `263d7c26` → `66d1670b` , added `flags:#` , added `collapsed:flags.0?true`
* `pageBlockTable` : added `compact:flags.2?true`
* `replyInlineMarkup` : id `48a30254` → `b2b15770` , added `flags:#` , added `force_reply:flags.5?true` , `rows` from `Vector<KeyboardButtonRow>` to `Vector<KeyboardInlineButtonRow>`
* `replyKeyboardMarkup` : added `force_reply:flags.5?true`
* `sendMessageRichMessageDraftAction` : id `a2cb24f9` → `52564893` , added `flags:#` , added `can_stop:flags.0?true` , added `keep_on_stop:flags.1?true`
* `sendMessageTextDraftAction` : id `376d975c` → `3630b85a` , added `flags:#` , added `can_stop:flags.0?true` , added `keep_on_stop:flags.1?true`

**Added methods** : `auth.finishFirebasePnvLogin` , `auth.firebasePnvSignUp` , `auth.initFirebasePnvLogin` , `ephemeral.deleteAllWelcomeMessages` , `ephemeral.deleteWelcomeMessage` , `ephemeral.editMessage` , `ephemeral.getWelcomeMessages`

**Changed methods**

* `ephemeral.deleteMessage` : id `a3c0d511` → `92f6e797` , added `flags:#` , `peer` from `InputPeer` to `flags.0?InputPeer`
* `ephemeral.sendMessage` : id `68cbd09f` → `ba8d5f35` , added `invert_media:flags.6?true` , added `welcome:flags.7?true` , added `anchor:flags.9?true` , added `noforwards:flags.10?true` , `peer` from `InputPeer` to `flags.8?InputPeer`
* `messages.forwardMessages` : added `from_ephemeral:flags.25?true`

**Added types** : `ButtonType` , `InlineButtonType` , `KeyboardInlineButton` , `KeyboardInlineButtonRow` , `PageButton` , `RichButtonStyle` , `auth.FirebasePnvIntent` , `ephemeral.WelcomeMessages`

## Layer 228

2026-07-10 , [telegramdesktop/tdesktop@138b937f](https://raw.githubusercontent.com/telegramdesktop/tdesktop/138b937f01a275000fb2e06b3d5b864f5b78cc81/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 227

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 23 | 0 | 6 |
| Methods | 16 | 0 | 2 |
| Types | 7 | 0 |  |

**Added constructors** : `communities.participantJoinedChats` , `communities.peerLinkRequests` , `community` , `communityForbidden` , `communityFull` , `communityPeer` , `communityPeerRequest` , `dialogCommunity` , `dialogPeerCommunity` , `ephemeralMessage` , `inputAiComposeToneSingleUse` , `inputDialogPeerCommunity` , `inputNotifyCommunity` , `inputReplyToEphemeralMessage` , `messageActionChangeCommunity` , `messages.composedRichMessageWithAI` , `messages.translatedRichMessage` , `notifyCommunity` , `textDiff` , `updateBotStarsSubscription` , `updateDeleteEphemeralMessages` , `updateEditEphemeralMessage` , `updateNewEphemeralMessage`

**Changed constructors**

* `botCommand` : id `c27ac8c7` → `9852d6d2` , added `flags:#` , added `ephemeral:flags.0?true`
* `channel` : id `1c32b11c` → `d49f34c6` , added `linked_community_id:flags2.20?long`
* `chatAdminRights` : added `manage_linked_peers:flags.19?true`
* `chatBannedRights` : added `manage_linked_peers:flags.28?true`
* `messages.chatInviteJoinResultWebView` : id `2f51c337` → `61ca29d3` , added `query_id:long` , removed `webview:WebViewResult`
* `user` : id `31774388` → `b1b8cc83` , added `linked_community_id:flags2.21?long`

**Added methods** : `communities.create` , `communities.getJoinedCommunities` , `communities.getParticipantJoinedChats` , `communities.getPeerLinkRequests` , `communities.toggleAllPeerLinkRequestApproval` , `communities.toggleCommunityCollapsedInDialogs` , `communities.toggleParticipantBanned` , `communities.togglePeerLink` , `communities.togglePeerLinkRequestApproval` , `ephemeral.deleteMessage` , `ephemeral.getCallbackAnswer` , `ephemeral.reportMessage` , `ephemeral.sendMessage` , `messages.composeRichMessageWithAI` , `messages.requestChatJoinWebView` , `messages.translateRichMessage`

**Changed methods**

* `channels.getAdminedPublicChannels` : added `for_community_peer:flags.3?true`
* `messages.searchGlobal` : id `4bc6589a` → `6126a43c` , added `community:flags.4?InputChannel`

**Added types** : `CommunityPeer` , `CommunityPeerRequest` , `EphemeralMessage` , `communities.ParticipantJoinedChats` , `communities.PeerLinkRequests` , `messages.ComposedRichMessageWithAI` , `messages.TranslatedRichMessage`

## Layer 227

2026-06-12 , [telegramdesktop/tdesktop@8165c7c6](https://raw.githubusercontent.com/telegramdesktop/tdesktop/8165c7c6c065c8abc94ec5076f75bee0a29b82e1/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 226

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 33 | 0 | 12 |
| Methods | 1 | 0 | 6 |
| Types | 3 | 0 |  |

**Added constructors** : `botInlineMessageRichMessage` , `inputBotInlineMessageRichMessage` , `inputPageBlockMap` , `inputRichFileDocument` , `inputRichFilePhoto` , `inputRichMessage` , `inputRichMessageHTML` , `inputRichMessageMarkdown` , `inputSendMessageRichMessageDraftAction` , `pageBlockBlockquoteBlocks` , `pageBlockHeading1` , `pageBlockHeading2` , `pageBlockHeading3` , `pageBlockHeading4` , `pageBlockHeading5` , `pageBlockHeading6` , `pageBlockMath` , `pageBlockThinking` , `richMessage` , `sendMessageRichMessageDraftAction` , `textAutoEmail` , `textAutoPhone` , `textAutoUrl` , `textBankCard` , `textBotCommand` , `textCashtag` , `textCustomEmoji` , `textDate` , `textHashtag` , `textMath` , `textMention` , `textMentionName` , `textSpoiler`

**Changed constructors**

* `draftMessage` : id `96eaa5eb` → `60fe3294` , added `rich_message:flags.9?RichMessage`
* `message` : id `95ef6f2b` → `7600b9d3` , added `rich_message:flags2.13?RichMessage`
* `messageReplyHeader` : added `reply_to_ephemeral:flags.13?true`
* `messages.chatInviteJoinResultWebView` : id `774bbdf4` → `2f51c337` , added `webview:WebViewResult` , removed `url:string` , removed `query_id:long`
* `pageBlockOrderedList` : id `9a8ae1e1` → `1fd6f6c1` , added `flags:#` , added `reversed:flags.2?true` , added `start:flags.0?int` , added `type:flags.1?string`
* `pageBlockPhoto` : added `spoiler:flags.1?true`
* `pageBlockVideo` : added `spoiler:flags.2?true`
* `pageListItemBlocks` : id `25e073fc` → `63ca67aa` , added `flags:#` , added `checkbox:flags.0?true` , added `checked:flags.1?true`
* `pageListItemText` : id `b92fb6cd` → `2f58683c` , added `flags:#` , added `checkbox:flags.0?true` , added `checked:flags.1?true`
* `pageListOrderedItemBlocks` : id `98dd8936` → `8ff2d5f0` , added `flags:#` , added `checkbox:flags.0?true` , added `checked:flags.1?true` , added `value:flags.3?int` , added `type:flags.4?string` , `num` from `string` to `flags.2?string`
* `pageListOrderedItemText` : id `5e068047` → `15031189` , added `flags:#` , added `checkbox:flags.0?true` , added `checked:flags.1?true` , added `value:flags.3?int` , added `type:flags.4?string` , `num` from `string` to `flags.2?string`
* `webViewResultUrl` : added `same_origin:flags.3?true`

**Added methods** : `messages.getRichMessage`

**Changed methods**

* `account.toggleWebBrowserSettingsException` : id `2d0a0571` → `60ed4229` , result from `Bool` to `Updates`
* `contacts.search` : id `11f812d8` → `05f58d0f` , added `flags:#` , added `broadcasts:flags.0?true` , added `bots:flags.1?true`
* `messages.editInlineBotMessage` : id `83557dba` → `a423bb51` , added `rich_message:flags.23?InputRichMessage`
* `messages.editMessage` : id `51e842e1` → `b106e66c` , added `rich_message:flags.23?InputRichMessage`
* `messages.saveDraft` : id `54ae308e` → `ad0fa15c` , added `rich_message:flags.9?InputRichMessage`
* `messages.sendMessage` : id `545cd15a` → `fef48f62` , added `rich_message:flags.23?InputRichMessage`

**Added types** : `InputRichFile` , `InputRichMessage` , `RichMessage`

## Layer 226

2026-06-09 , [telegramdesktop/tdesktop@5c5bacaf](https://raw.githubusercontent.com/telegramdesktop/tdesktop/5c5bacaf419ecf16c57d20517bd2231d17f8f8af/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 225

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 13 | 0 | 4 |
| Methods | 6 | 0 | 3 |
| Types | 4 | 0 |  |

**Added constructors** : `account.webBrowserSettings` , `account.webBrowserSettingsNotModified` , `joinChatBotResultApproved` , `joinChatBotResultDeclined` , `joinChatBotResultQueued` , `joinChatBotResultWebView` , `messages.chatInviteJoinResultOk` , `messages.chatInviteJoinResultWebView` , `updateJoinChatWebViewDecision` , `updateNewBotConnection` , `updateWebBrowserException` , `updateWebBrowserSettings` , `webDomainException`

**Changed constructors**

* `channelFull` : id `e4e0b29d` → `a04e8d3a` , added `guard_bot_id:flags2.23?long`
* `connectedBot` : id `cd64636c` → `033ed001` , added `device:flags.0?string` , added `date:flags.1?int` , added `location:flags.2?string`
* `updateBotChatInviteRequester` : id `11dfa986` → `7cb34d79` , added `flags:#` , added `query_id:flags.0?long`
* `user` : added `bot_guard:flags2.20?true`

**Added methods** : `account.confirmBotConnection` , `account.deleteWebBrowserSettingsExceptions` , `account.getWebBrowserSettings` , `account.toggleWebBrowserSettingsException` , `account.updateWebBrowserSettings` , `bots.setJoinChatResults`

**Changed methods**

* `channels.joinChannel` : id `24b524c5` → `7f6a1e22` , result from `Updates` to `messages.ChatInviteJoinResult`
* `channels.toggleJoinRequest` : id `4c2985b6` → `0ecc2618` , added `flags:#` , added `apply_to_invites:flags.1?true` , added `guard_bot:flags.0?InputUser`
* `messages.importChatInvite` : id `6c50051c` → `de91436e` , result from `Updates` to `messages.ChatInviteJoinResult`

**Added types** : `JoinChatBotResult` , `WebDomainException` , `account.WebBrowserSettings` , `messages.ChatInviteJoinResult`

## Layer 225

2026-05-11 , [telegramdesktop/tdesktop@caf06e70](https://raw.githubusercontent.com/telegramdesktop/tdesktop/caf06e708a586458c80ce0f57742323ddeba52c6/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 224

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 14 | 0 | 7 |
| Methods | 14 | 0 | 2 |
| Types | 6 | 0 |  |

**Added constructors** : `aiComposeTone` , `aiComposeToneDefault` , `aiComposeToneExample` , `aicompose.tones` , `aicompose.tonesNotModified` , `bots.accessSettings` , `inputAiComposeToneDefault` , `inputAiComposeToneID` , `inputAiComposeToneSlug` , `stats.pollStats` , `topPeerCategoryBotsGuestChat` , `updateAiComposeTones` , `updateBotGuestChatQuery` , `webPageAttributeAiComposeTone`

**Changed constructors**

* `auth.sentCodePaymentRequired` : id `e0955a3c` → `f8827ebf` , added `premium_days:int`
* `chatBannedRights` : added `send_reactions:flags.27?true`
* `inputStorePaymentAuthCode` : id `9bb2636d` → `3fc18057` , added `premium_days:int`
* `message` : id `3ae56482` → `95ef6f2b` , added `guestchat_via_from:flags2.19?Peer`
* `poll` : id `b8425be9` → `966e2dbf` , added `subscribers_only:flags.11?true` , added `countries_iso2:flags.12?Vector<string>`
* `pollResults` : added `can_view_stats:flags.7?true`
* `user` : added `bot_guestchat:flags2.19?true`

**Added methods** : `aicompose.createTone` , `aicompose.deleteTone` , `aicompose.getTone` , `aicompose.getToneExample` , `aicompose.getTones` , `aicompose.saveTone` , `aicompose.updateTone` , `bots.editAccessSettings` , `bots.getAccessSettings` , `messages.deleteParticipantReaction` , `messages.deleteParticipantReactions` , `messages.getPersonalChannelHistory` , `messages.setBotGuestChatResult` , `stats.getPollStats`

**Changed methods**

* `contacts.getTopPeers` : added `bots_guestchat:flags.17?true`
* `messages.composeMessageWithAI` : id `fd426afe` → `daecc589` , added `tone:flags.2?InputAiComposeTone` , removed `change_tone:flags.2?string`

**Added types** : `AiComposeTone` , `AiComposeToneExample` , `InputAiComposeTone` , `aicompose.Tones` , `bots.AccessSettings` , `stats.PollStats`

## Layer 224

2026-03-30 , [telegramdesktop/tdesktop@c7ec23b8](https://raw.githubusercontent.com/telegramdesktop/tdesktop/c7ec23b87298db65e98a6bc86e5df35cb50dfa73/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 223

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 14 | 0 | 20 |
| Methods | 12 | 0 | 7 |
| Types | 4 | 0 |  |

**Added constructors** : `bots.exportedBotToken` , `bots.requestedButton` , `inputMessageReadMetric` , `inputMessagesFilterPoll` , `inputPollAnswer` , `messageActionManagedBotCreated` , `messageActionPollAppendAnswer` , `messageActionPollDeleteAnswer` , `messageEntityDiffDelete` , `messageEntityDiffInsert` , `messageEntityDiffReplace` , `messages.composedMessageWithAI` , `requestPeerTypeCreateBot` , `updateManagedBot`

**Changed constructors**

* `dialog` : id `d58a08c6` → `fc89f7f3` , added `unread_poll_votes_count:int`
* `forumTopic` : id `cdff0eca` → `fcdad815` , added `unread_poll_votes_count:int`
* `inputMediaPhoto` : id `b3ba0635` → `e3af4434` , added `live_photo:flags.2?true` , added `video:flags.2?InputDocument`
* `inputMediaPoll` : id `0f94e5f1` → `883a4108` , added `attached_media:flags.3?InputMedia` , added `solution_media:flags.2?InputMedia` , `correct_answers` from `flags.0?Vector<bytes>` to `flags.0?Vector<int>`
* `inputMediaUploadedPhoto` : id `1e287d04` → `7d8375da` , added `live_photo:flags.3?true` , added `video:flags.3?InputDocument`
* `inputReplyToMessage` : id `869fbe10` → `3bd4b7c2` , added `poll_option:flags.7?bytes`
* `messageMediaPhoto` : id `695150d7` → `e216eb63` , added `live_photo:flags.4?true` , added `video:flags.4?Document`
* `messageMediaPoll` : id `4bd6e798` → `773f4e66` , added `flags:#` , added `attached_media:flags.0?MessageMedia`
* `messageReplyHeader` : id `6917560b` → `1b97dd66` , added `poll_option:flags.12?bytes`
* `poll` : id `58747131` → `b8425be9` , added `open_answers:flags.6?true` , added `revoting_disabled:flags.7?true` , added `shuffle_answers:flags.8?true` , added `hide_results_until_close:flags.9?true` , added `creator:flags.10?true` , added `hash:long`
* `pollAnswer` : id `ff16e2ca` → `4b7d786a` , added `flags:#` , added `media:flags.0?MessageMedia` , added `added_by:flags.1?Peer` , added `date:flags.1?int`
* `pollAnswerVoters` : id `3b6ddad2` → `3645230a` , added `recent_voters:flags.2?Vector<Peer>` , `voters` from `int` to `flags.2?int`
* `pollResults` : id `7adf2420` → `ba7bb15e` , added `has_unread_votes:flags.6?true` , added `solution_media:flags.5?MessageMedia`
* `reactionsNotifySettings` : id `56e34970` → `71e4ea58` , added `poll_votes_notify_from:flags.2?ReactionNotificationsFrom`
* `storyItem` : id `edf164f1` → `16a4b93c` , added `music:flags.20?Document`
* `updateMessagePoll` : id `aca1657b` → `d64c522b` , added `peer:flags.1?Peer` , added `msg_id:flags.1?int` , added `top_msg_id:flags.2?int`
* `updateMessagePollVote` : id `24f40e77` → `7699f014` , added `positions:Vector<int>`
* `urlAuthResultRequest` : id `f8f8eb1e` → `3cd623ec` , added `is_app:flags.6?true` , added `verified_app_name:flags.7?string`
* `user` : added `bot_can_manage_bots:flags2.18?true`
* `userFull` : id `a02bc13e` → `06cbe645` , added `unofficial_security_risk:flags2.26?true` , added `bot_manager_id:flags2.25?long`

**Added methods** : `bots.checkUsername` , `bots.createBot` , `bots.exportBotToken` , `bots.getRequestedWebViewButton` , `bots.requestWebViewButton` , `messages.addPollAnswer` , `messages.composeMessageWithAI` , `messages.deletePollAnswer` , `messages.getUnreadPollVotes` , `messages.readPollVotes` , `messages.reportMusicListen` , `messages.reportReadMetrics`

**Changed methods**

* `messages.getPollResults` : id `73bb643b` → `eda3e33b` , added `poll_hash:long`
* `messages.sendBotRequestedPeer` : id `91b2d060` → `6c5cf2a7` , added `flags:#` , added `webapp_req_id:flags.1?string` , `msg_id` from `int` to `flags.0?int`
* `messages.summarizeText` : id `9d4104e2` → `abbbd346` , added `tone:flags.2?string`
* `messages.translateText` : id `63183030` → `a5eec345` , added `tone:flags.2?string`
* `payments.getResaleStarGifts` : added `stars_only:flags.5?true`
* `stories.editStory` : id `b583ba46` → `2c63a72b` , added `music:flags.4?InputDocument`
* `stories.sendStory` : id `737fc2ec` → `8f9e6898` , added `music:flags.9?InputDocument`

**Added types** : `InputMessageReadMetric` , `bots.ExportedBotToken` , `bots.RequestedButton` , `messages.ComposedMessageWithAI`

## Layer 223

2026-02-28 , [telegramdesktop/tdesktop@6327bac6](https://raw.githubusercontent.com/telegramdesktop/tdesktop/6327bac6c22343cdfc4cd1f1d51eb9dad5ef4cba/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 222

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 5 | 0 | 12 |
| Methods | 5 | 2 | 4 |
| Types | 0 | 0 |  |

**Added constructors** : `channelAdminLogEventActionParticipantEditRank` , `messageActionNoForwardsRequest` , `messageActionNoForwardsToggle` , `messageEntityFormattedDate` , `updateChatParticipantRank`

**Changed constructors**

* `channelAdminLogEventsFilter` : added `edit_rank:flags.19?true`
* `channelParticipant` : id `cb397619` → `1bd54456` , added `rank:flags.2?string`
* `channelParticipantBanned` : id `6df8014e` → `d5f0ad91` , added `rank:flags.2?string`
* `channelParticipantSelf` : id `4f607bef` → `a9478a1a` , added `rank:flags.2?string`
* `chatAdminRights` : added `manage_ranks:flags.18?true`
* `chatBannedRights` : added `edit_rank:flags.26?true`
* `chatParticipant` : id `c02d4007` → `38e79fde` , added `flags:#` , added `rank:flags.0?string`
* `chatParticipantAdmin` : id `a0933f5b` → `0360d5d2` , added `flags:#` , added `rank:flags.0?string`
* `chatParticipantCreator` : id `e46bcee4` → `e1f867b8` , added `flags:#` , added `rank:flags.0?string`
* `message` : id `9cb490e9` → `3ae56482` , added `from_rank:flags2.12?string`
* `urlAuthResultRequest` : id `32fabf1a` → `f8f8eb1e` , added `match_codes_first:flags.5?true` , added `match_codes:flags.3?Vector<string>` , added `user_id_hint:flags.4?long`
* `userFull` : added `noforwards_my_enabled:flags2.23?true` , added `noforwards_peer_enabled:flags2.24?true`

**Added methods** : `messages.checkUrlAuthMatchCode` , `messages.declineUrlAuth` , `messages.editChatCreator` , `messages.editChatParticipantRank` , `messages.getFutureChatCreatorAfterLeave`

**Removed methods** : `channels.editCreator` , `channels.getFutureCreatorAfterLeave`

**Changed methods**

* `channels.editAdmin` : id `d33c8902` → `9a98ad68` , added `flags:#` , `rank` from `string` to `flags.0?string`
* `messages.acceptUrlAuth` : id `b12c7125` → `67a3f0de` , added `match_code:flags.4?string`
* `messages.requestUrlAuth` : id `198fb446` → `894cc99c` , added `in_app_origin:flags.3?string`
* `messages.toggleNoForwards` : id `b11eafa2` → `b2081a35` , added `flags:#` , added `request_msg_id:flags.0?int`

## Layer 222

2026-02-01 , [telegramdesktop/tdesktop@134b4b42](https://raw.githubusercontent.com/telegramdesktop/tdesktop/134b4b427386878c9f4b0bb23e7b6b67172c3605/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 221

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 9 | 0 | 28 |
| Methods | 3 | 0 | 2 |
| Types | 2 | 0 |  |

**Added constructors** : `keyboardButtonStyle` , `messageActionChangeCreator` , `messageActionNewCreatorPending` , `starGiftAttributeRarity` , `starGiftAttributeRarityEpic` , `starGiftAttributeRarityLegendary` , `starGiftAttributeRarityRare` , `starGiftAttributeRarityUncommon` , `updateStarGiftCraftFail`

**Changed constructors**

* `channelForbidden` : added `monoforum:flags.10?true`
* `inputKeyboardButtonRequestPeer` : id `c9662d05` → `02b78156` , added `style:flags.10?KeyboardButtonStyle`
* `inputKeyboardButtonUrlAuth` : id `d02e7fd4` → `68013e72` , added `style:flags.10?KeyboardButtonStyle`
* `inputKeyboardButtonUserProfile` : id `e988037b` → `7d5e07c7` , added `flags:#` , added `style:flags.10?KeyboardButtonStyle`
* `keyboardButton` : id `a2fa4880` → `7d170cff` , added `flags:#` , added `style:flags.10?KeyboardButtonStyle`
* `keyboardButtonBuy` : id `afd93fbb` → `3fa53905` , added `flags:#` , added `style:flags.10?KeyboardButtonStyle`
* `keyboardButtonCallback` : id `35bbdb6b` → `e62bc960` , added `style:flags.10?KeyboardButtonStyle`
* `keyboardButtonCopy` : id `75d2698e` → `bcc4af10` , added `flags:#` , added `style:flags.10?KeyboardButtonStyle`
* `keyboardButtonGame` : id `50f41ccf` → `89c590f9` , added `flags:#` , added `style:flags.10?KeyboardButtonStyle`
* `keyboardButtonRequestGeoLocation` : id `fc796b3f` → `aa40f94d` , added `flags:#` , added `style:flags.10?KeyboardButtonStyle`
* `keyboardButtonRequestPeer` : id `53d7bfd8` → `5b0f15f5` , added `flags:#` , added `style:flags.10?KeyboardButtonStyle`
* `keyboardButtonRequestPhone` : id `b16a6c29` → `417efd8f` , added `flags:#` , added `style:flags.10?KeyboardButtonStyle`
* `keyboardButtonRequestPoll` : id `bbc7515d` → `7a11d782` , added `style:flags.10?KeyboardButtonStyle`
* `keyboardButtonSimpleWebView` : id `a0c0505c` → `e15c4370` , added `flags:#` , added `style:flags.10?KeyboardButtonStyle`
* `keyboardButtonSwitchInline` : id `93b9fbb5` → `991399fc` , added `style:flags.10?KeyboardButtonStyle`
* `keyboardButtonUrl` : id `258aff05` → `d80c25ec` , added `flags:#` , added `style:flags.10?KeyboardButtonStyle`
* `keyboardButtonUrlAuth` : id `10b78d29` → `f51006f9` , added `style:flags.10?KeyboardButtonStyle`
* `keyboardButtonUserProfile` : id `308660c1` → `c0fd5d09` , added `flags:#` , added `style:flags.10?KeyboardButtonStyle`
* `keyboardButtonWebView` : id `13767230` → `e846b1a0` , added `flags:#` , added `style:flags.10?KeyboardButtonStyle`
* `messageActionStarGiftUnique` : id `95728543` → `e6c31522` , added `craft:flags.16?true` , added `can_craft_at:flags.15?int`
* `savedStarGift` : id `ead6805e` → `41df43fc` , added `can_craft_at:flags.20?int`
* `starGiftAttributeBackdrop` : id `d93d859c` → `9f2504e4` , added `rarity:StarGiftAttributeRarity` , removed `rarity_permille:int`
* `starGiftAttributeModel` : id `39d99013` → `565251e2` , added `flags:#` , added `crafted:flags.0?true` , added `rarity:StarGiftAttributeRarity` , removed `rarity_permille:int`
* `starGiftAttributePattern` : id `13acff19` → `4e7085ea` , added `rarity:StarGiftAttributeRarity` , removed `rarity_permille:int`
* `starGiftUnique` : id `569d64c9` → `85f0a9cd` , added `burned:flags.14?true` , added `crafted:flags.15?true` , added `craft_chance_permille:flags.16?int`
* `urlAuthResultAccepted` : id `8f8c0e4e` → `623a8fa0` , added `flags:#` , `url` from `string` to `flags.0?string`
* `urlAuthResultRequest` : id `92d33a0e` → `32fabf1a` , added `request_phone_number:flags.1?true` , added `browser:flags.2?string` , added `platform:flags.2?string` , added `ip:flags.2?string` , added `region:flags.2?string`
* `user` : added `bot_forum_can_manage_topics:flags2.17?true`

**Added methods** : `channels.getFutureCreatorAfterLeave` , `payments.craftStarGift` , `payments.getCraftStarGifts`

**Changed methods**

* `messages.acceptUrlAuth` : added `share_phone_number:flags.3?true`
* `payments.getResaleStarGifts` : added `for_craft:flags.4?true`

**Added types** : `KeyboardButtonStyle` , `StarGiftAttributeRarity`

## Layer 221

2025-12-29 , [telegramdesktop/tdesktop@a36a30ce](https://raw.githubusercontent.com/telegramdesktop/tdesktop/a36a30ce01513ec44c27c1781939fd45f6de1c86/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 220

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 6 | 0 | 2 |
| Methods | 2 | 0 | 0 |
| Types | 2 | 0 |  |

**Added constructors** : `inputMediaStakeDice` , `inputPasskeyCredentialFirebasePNV` , `messages.emojiGameDiceInfo` , `messages.emojiGameOutcome` , `messages.emojiGameUnavailable` , `updateEmojiGameInfo`

**Changed constructors**

* `message` : id `b92f76cf` → `9cb490e9` , added `summary_from_language:flags2.11?string`
* `messageMediaDice` : id `3f7ee58b` → `08cbec07` , added `flags:#` , added `game_outcome:flags.0?messages.EmojiGameOutcome`

**Added methods** : `messages.getEmojiGameInfo` , `messages.summarizeText`

**Added types** : `messages.EmojiGameInfo` , `messages.EmojiGameOutcome`

## Layer 220

2025-12-05 , [telegramdesktop/tdesktop@f01c93ed](https://raw.githubusercontent.com/telegramdesktop/tdesktop/f01c93ed58bf9a97239222817bfef6700a1077d9/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 219

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 6 | 0 | 11 |
| Methods | 3 | 0 | 0 |
| Types | 3 | 0 |  |

**Added constructors** : `messageActionStarGiftPurchaseOffer` , `messageActionStarGiftPurchaseOfferDeclined` , `payments.starGiftUpgradeAttributes` , `starGiftAuctionRound` , `starGiftAuctionRoundExtendable` , `starGiftBackground`

**Changed constructors**

* `messageActionStarGift` : id `db596550` → `ea2c31d3` , added `gift_num:flags.19?int`
* `messageActionStarGiftUnique` : added `from_offer:flags.14?true`
* `payments.starGiftActiveAuctions` : id `97f187d8` → `aef6abbc` , added `chats:Vector<Chat>`
* `payments.starGiftAuctionState` : id `0e98e474` → `6b39f4ec` , added `chats:Vector<Chat>`
* `savedStarGift` : id `8983a452` → `ead6805e` , added `gift_num:flags.19?int`
* `starGift` : id `1b9a4d7f` → `313a9547` , added `auction_start_date:flags.11?int` , added `upgrade_variants:flags.12?int` , added `background:flags.13?StarGiftBackground`
* `starGiftAuctionAcquiredGift` : id `ab60e20b` → `42b00348` , added `gift_num:flags.2?int`
* `starGiftAuctionState` : id `5db04f4b` → `771a4e66` , added `last_gift_num:int` , added `rounds:Vector<StarGiftAuctionRound>`
* `starGiftAuctionStateFinished` : id `7d967c3a` → `972dabbf` , added `flags:#` , added `listed_count:flags.0?int` , added `fragment_listed_count:flags.1?int` , added `fragment_listed_url:flags.1?string`
* `starGiftUnique` : id `b0bf741b` → `569d64c9` , added `value_usd_amount:flags.8?long` , added `offer_min_stars:flags.13?int`
* `webPageAttributeStarGiftAuction` : id `034986ab` → `01c641c2` , removed `center_color:int` , removed `edge_color:int` , removed `text_color:int`

**Added methods** : `payments.getStarGiftUpgradeAttributes` , `payments.resolveStarGiftOffer` , `payments.sendStarGiftOffer`

**Added types** : `StarGiftAuctionRound` , `StarGiftBackground` , `payments.StarGiftUpgradeAttributes`

## Layer 219

2025-12-05 , [telegramdesktop/tdesktop@4829c6d0](https://raw.githubusercontent.com/telegramdesktop/tdesktop/4829c6d02810a3278ed97c65bb9973ba282410e0/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 218

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 7 | 0 | 2 |
| Methods | 6 | 0 | 1 |
| Types | 6 | 0 |  |

**Added constructors** : `account.passkeyRegistrationOptions` , `account.passkeys` , `auth.passkeyLoginOptions` , `inputPasskeyCredentialPublicKey` , `inputPasskeyResponseLogin` , `inputPasskeyResponseRegister` , `passkey`

**Changed constructors**

* `groupCallDonor` : removed `anonymous:flags.2?true`
* `starsTransaction` : added `offer:flags.29?true`

**Added methods** : `account.deletePasskey` , `account.getPasskeys` , `account.initPasskeyRegistration` , `account.registerPasskey` , `auth.finishPasskeyLogin` , `auth.initPasskeyLogin`

**Changed methods**

* `messages.forwardMessages` : id `41d41ade` → `13704a7c` , added `effect:flags.18?long`

**Added types** : `InputPasskeyCredential` , `InputPasskeyResponse` , `Passkey` , `account.PasskeyRegistrationOptions` , `account.Passkeys` , `auth.PasskeyLoginOptions`

## Layer 218

2025-11-15 , [telegramdesktop/tdesktop@cab93600](https://raw.githubusercontent.com/telegramdesktop/tdesktop/cab93600dd263ae52bb22c83805ad3bb3c28034b/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 217

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 17 | 0 | 3 |
| Methods | 3 | 0 | 0 |
| Types | 9 | 0 |  |

**Added constructors** : `auctionBidLevel` , `inputInvoiceStarGiftAuctionBid` , `inputStarGiftAuction` , `inputStarGiftAuctionSlug` , `payments.starGiftActiveAuctions` , `payments.starGiftActiveAuctionsNotModified` , `payments.starGiftAuctionAcquiredGifts` , `payments.starGiftAuctionState` , `starGiftActiveAuctionState` , `starGiftAuctionAcquiredGift` , `starGiftAuctionState` , `starGiftAuctionStateFinished` , `starGiftAuctionStateNotModified` , `starGiftAuctionUserState` , `updateStarGiftAuctionState` , `updateStarGiftAuctionUserState` , `webPageAttributeStarGiftAuction`

**Changed constructors**

* `messageActionStarGift` : id `f24de7fa` → `db596550` , added `auction_acquired:flags.17?true` , added `to_id:flags.18?Peer`
* `starGift` : id `80ac53c3` → `1b9a4d7f` , added `auction:flags.11?true` , added `auction_slug:flags.11?string` , added `gifts_per_round:flags.11?int`
* `starsTransaction` : added `stargift_auction_bid:flags.28?true`

**Added methods** : `payments.getStarGiftActiveAuctions` , `payments.getStarGiftAuctionAcquiredGifts` , `payments.getStarGiftAuctionState`

**Added types** : `AuctionBidLevel` , `InputStarGiftAuction` , `StarGiftActiveAuctionState` , `StarGiftAuctionAcquiredGift` , `StarGiftAuctionState` , `StarGiftAuctionUserState` , `payments.StarGiftActiveAuctions` , `payments.StarGiftAuctionAcquiredGifts` , `payments.StarGiftAuctionState`

## Layer 217

2025-11-15 , [telegramdesktop/tdesktop@605ad0a0](https://raw.githubusercontent.com/telegramdesktop/tdesktop/605ad0a01c40b423facde9220596eef8ffe35b13/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 216

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 8 | 0 | 15 |
| Methods | 5 | 0 | 9 |
| Types | 4 | 0 |  |

**Added constructors** : `groupCallDonor` , `groupCallMessage` , `inputPrivacyKeySavedMusic` , `messageMediaVideoStream` , `phone.groupCallStars` , `privacyKeySavedMusic` , `recentStory` , `updateDeleteGroupCallMessages`

**Changed constructors**

* `channel` : id `fe685355` → `1c32b11c` , `stories_max_id` from `flags2.4?int` to `flags2.4?RecentStory`
* `disallowedGiftsSettings` : added `disallow_stargifts_from_channels:flags.4?true`
* `groupCall` : id `553b0ba1` → `efb2b617` , added `send_paid_messages_stars:flags.20?long` , added `default_send_as:flags.21?Peer`
* `groupCallParticipant` : id `eba636fe` → `2a3dc7ac` , added `paid_stars_total:flags.16?long`
* `inputPhoneContact` : id `f392b7f4` → `6a1dc4be` , added `flags:#` , added `note:flags.0?TextWithEntities`
* `message` : id `9815cec8` → `b92f76cf` , added `schedule_repeat_period:flags2.10?int`
* `messageActionGiftCode` : id `56d03994` → `31c48347` , added `days:int` , removed `months:int`
* `messageActionGiftPremium` : id `6c6274fa` → `48e91302` , added `days:int` , removed `months:int`
* `payments.checkedGiftCode` : id `284a1096` → `eb983f8f` , added `days:int` , removed `months:int`
* `starsTransaction` : added `phonegroup_message:flags.27?true`
* `storyItemSkipped` : added `live:flags.9?true`
* `todoCompletion` : id `4cc120b7` → `221bb5e4` , `completed_by` from `long` to `Peer`
* `updateGroupCall` : id `97d64341` → `9d2216e0` , added `live_story:flags.2?true` , added `peer:flags.1?Peer` , removed `chat_id:flags.0?long`
* `updateGroupCallMessage` : id `78c314e0` → `d8326f0d` , removed `from_id:Peer` , removed `random_id:long` , `message` from `TextWithEntities` to `GroupCallMessage`
* `user` : id `020b1422` → `31774388` , `stories_max_id` from `flags2.5?int` to `flags2.5?RecentStory`

**Added methods** : `phone.deleteGroupCallMessages` , `phone.deleteGroupCallParticipantMessages` , `phone.getGroupCallStars` , `phone.saveDefaultSendAs` , `stories.startLive`

**Changed methods**

* `channels.getSendAs` : added `for_live_stories:flags.1?true`
* `messages.editMessage` : id `dfd14005` → `51e842e1` , added `schedule_repeat_period:flags.18?int`
* `messages.forwardMessages` : id `978928ca` → `41d41ade` , added `schedule_repeat_period:flags.24?int`
* `messages.sendMedia` : id `ac55d9c1` → `0330e77f` , added `schedule_repeat_period:flags.24?int`
* `messages.sendMessage` : id `fe05dc9a` → `545cd15a` , added `schedule_repeat_period:flags.24?int`
* `phone.getGroupCallStreamRtmpUrl` : id `deb3abbf` → `5af4c73a` , added `flags:#` , added `live_story:flags.0?true`
* `phone.sendGroupCallMessage` : id `87893014` → `b1d11410` , added `flags:#` , added `allow_paid_stars:flags.0?long` , added `send_as:flags.1?InputPeer` , result from `Bool` to `Updates`
* `phone.toggleGroupCallSettings` : id `e9723804` → `974392f2` , added `send_paid_messages_stars:flags.3?long`
* `stories.getPeerMaxIDs` : id `535983c3` → `78499170` , result from `Vector<int>` to `Vector<RecentStory>`

**Added types** : `GroupCallDonor` , `GroupCallMessage` , `RecentStory` , `phone.GroupCallStars`

## Layer 216

2025-10-10 , [telegramdesktop/tdesktop@5e40d60e](https://raw.githubusercontent.com/telegramdesktop/tdesktop/5e40d60e34efaa274c23e75b9e206f92e5764517/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 215

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 8 | 2 | 12 |
| Methods | 11 | 7 | 4 |
| Types | 0 | 0 |  |

**Added constructors** : `inputPeerColorCollectible` , `messageActionSuggestBirthday` , `peerColorCollectible` , `sendMessageTextDraftAction` , `updateGroupCallEncryptedMessage` , `updateGroupCallMessage` , `updatePinnedForumTopic` , `updatePinnedForumTopics`

**Removed constructors** : `updateChannelPinnedTopic` , `updateChannelPinnedTopics`

**Changed constructors**

* `forumTopic` : id `71701da9` → `cdff0eca` , added `title_missing:flags.7?true` , added `peer:Peer`
* `groupCall` : added `messages_enabled:flags.17?true` , added `can_change_messages_enabled:flags.18?true` , added `min:flags.19?true`
* `messageActionStarGiftUnique` : added `assigned:flags.13?true`
* `messageActionTopicCreate` : added `title_missing:flags.1?true`
* `messages.messages` : id `8c718e87` → `1d73e7ea` , added `topics:Vector<ForumTopic>`
* `messages.messagesSlice` : id `762b263d` → `5f206716` , added `topics:Vector<ForumTopic>`
* `starGift` : added `peer_color_available:flags.10?true`
* `starGiftUnique` : id `1befe865` → `b0bf741b` , added `peer_color:flags.11?PeerColor` , added `host_id:flags.12?Peer`
* `updateReadHistoryInbox` : id `9c974fdf` → `9e84bc99` , added `top_msg_id:flags.1?int`
* `updateUserTyping` : id `c01e857f` → `2a17bf5c` , added `flags:#` , added `top_msg_id:flags.0?int`
* `user` : added `bot_forum_view:flags2.16?true`
* `userFull` : id `c577b5ad` → `a02bc13e` , added `note:flags2.22?TextWithEntities`

**Added methods** : `contacts.updateContactNote` , `messages.createForumTopic` , `messages.deleteTopicHistory` , `messages.editForumTopic` , `messages.getForumTopics` , `messages.getForumTopicsByID` , `messages.reorderPinnedForumTopics` , `messages.updatePinnedForumTopic` , `phone.sendGroupCallEncryptedMessage` , `phone.sendGroupCallMessage` , `users.suggestBirthday`

**Removed methods** : `channels.createForumTopic` , `channels.deleteTopicHistory` , `channels.editForumTopic` , `channels.getForumTopics` , `channels.getForumTopicsByID` , `channels.reorderPinnedForumTopics` , `channels.updatePinnedForumTopic`

**Changed methods**

* `account.updateColor` : id `7cefa15d` → `684d214e` , removed `background_emoji_id:flags.0?long` , `color` from `flags.2?int` to `flags.2?PeerColor`
* `contacts.addContact` : id `e8f463d0` → `d9ba2e54` , added `note:flags.1?TextWithEntities`
* `payments.getSavedStarGifts` : added `peer_color_available:flags.9?true` , added `exclude_hosted:flags.10?true`
* `phone.toggleGroupCallSettings` : id `74bbb43d` → `e9723804` , added `messages_enabled:flags.2?Bool`

## Layer 215

2025-10-10 , [telegramdesktop/tdesktop@d30dd745](https://raw.githubusercontent.com/telegramdesktop/tdesktop/d30dd7450fedca35c7bb66a02f30c5119fa38f68/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 214

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 3 | 0 | 6 |
| Methods | 1 | 0 | 1 |
| Types | 1 | 0 |  |

**Added constructors** : `inputInvoicePremiumAuthCode` , `inputInvoiceStarGiftDropOriginalDetails` , `starGiftUpgradePrice`

**Changed constructors**

* `account.chatThemes` : id `16484857` → `be098173` , `next_offset` from `flags.0?int` to `flags.0?string`
* `auth.sentCodePaymentRequired` : id `d7a2fcf9` → `e0955a3c` , added `currency:string` , added `amount:long`
* `messageActionStarGiftUnique` : id `34f762f3` → `95728543` , added `drop_original_details_stars:flags.12?long`
* `payments.starGiftUpgradePreview` : id `167bd90b` → `3de1dfed` , added `prices:Vector<StarGiftUpgradePrice>` , added `next_prices:Vector<StarGiftUpgradePrice>`
* `savedStarGift` : id `19a9b572` → `8983a452` , added `drop_original_details_stars:flags.18?long`
* `starsTransaction` : added `stargift_drop_original_details:flags.26?true`

**Added methods** : `auth.checkPaidAuth`

**Changed methods**

* `account.getUniqueGiftChatThemes` : id `fe74ef9f` → `e42ce9c9` , `offset` from `int` to `string`

**Added types** : `StarGiftUpgradePrice`

## Layer 214

2025-08-31 , [telegramdesktop/tdesktop@d51944e6](https://raw.githubusercontent.com/telegramdesktop/tdesktop/d51944e6a5fa42cfaddbf948fe3777e1b226f6e5/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 213

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 7 | 0 | 4 |
| Methods | 1 | 0 | 1 |
| Types | 3 | 0 |  |

**Added constructors** : `account.chatThemes` , `account.chatThemesNotModified` , `chatTheme` , `chatThemeUniqueGift` , `inputChatTheme` , `inputChatThemeEmpty` , `inputChatThemeUniqueGift`

**Changed constructors**

* `auth.sentCodePaymentRequired` : id `d7cef980` → `d7a2fcf9` , added `support_email_address:string` , added `support_email_subject:string`
* `messageActionSetChatTheme` : id `aa786345` → `b91bbd3a` , added `theme:ChatTheme` , removed `emoticon:string`
* `starGiftUnique` : id `26a5553e` → `1befe865` , added `theme_available:flags.9?true` , added `theme_peer:flags.10?Peer`
* `userFull` : id `3fd81e28` → `c577b5ad` , added `theme:flags.15?ChatTheme` , removed `theme_emoticon:flags.15?string`

**Added methods** : `account.getUniqueGiftChatThemes`

**Changed methods**

* `messages.setChatTheme` : id `e63be13f` → `081202c9` , added `theme:InputChatTheme` , removed `emoticon:string`

**Added types** : `ChatTheme` , `InputChatTheme` , `account.ChatThemes`

## Layer 213

2025-08-31 , [telegramdesktop/tdesktop@0e43fd4d](https://raw.githubusercontent.com/telegramdesktop/tdesktop/0e43fd4d00ec6aed1a84304797ddbb358b2d7dfb/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 212

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 14 | 0 | 8 |
| Methods | 7 | 0 | 0 |
| Types | 4 | 0 |  |

**Added constructors** : `account.savedMusicIds` , `account.savedMusicIdsNotModified` , `payments.checkCanSendGiftResultFail` , `payments.checkCanSendGiftResultOk` , `profileTabFiles` , `profileTabGifs` , `profileTabGifts` , `profileTabLinks` , `profileTabMedia` , `profileTabMusic` , `profileTabPosts` , `profileTabVoice` , `users.savedMusic` , `users.savedMusicNotModified`

**Changed constructors**

* `channelFull` : id `e07429de` → `e4e0b29d` , added `main_tab:flags2.22?ProfileTab`
* `inputStorePaymentStarsTopup` : id `dddd0f56` → `f9a2a6cb` , added `flags:#` , added `spend_purpose_peer:flags.0?InputPeer`
* `messageActionStarGift` : added `upgrade_separate:flags.16?true`
* `messages.webPagePreview` : id `b53e8b21` → `8c9a88ac` , added `chats:Vector<Chat>`
* `payments.uniqueStarGift` : id `caa2f60b` → `416c56e8` , added `chats:Vector<Chat>`
* `savedStarGift` : added `upgrade_separate:flags.17?true`
* `starGift` : id `00bcff5b` → `80ac53c3` , added `locked_until_date:flags.9?int`
* `userFull` : id `7e63ce1f` → `3fd81e28` , added `main_tab:flags2.20?ProfileTab` , added `saved_music:flags2.21?Document`

**Added methods** : `account.getSavedMusicIds` , `account.saveMusic` , `account.setMainProfileTab` , `channels.setMainProfileTab` , `payments.checkCanSendGift` , `users.getSavedMusic` , `users.getSavedMusicByID`

**Added types** : `ProfileTab` , `account.SavedMusicIds` , `payments.CheckCanSendGiftResult` , `users.SavedMusic`

## Layer 212

2025-08-31 , [telegramdesktop/tdesktop@2834a83e](https://raw.githubusercontent.com/telegramdesktop/tdesktop/2834a83eec5a3be7027b70160002c8c6a1dee0c1/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 211

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 2 | 0 | 5 |
| Methods | 1 | 0 | 1 |
| Types | 1 | 0 |  |

**Added constructors** : `inputInvoiceStarGiftPrepaidUpgrade` , `payments.uniqueStarGiftValueInfo`

**Changed constructors**

* `messageActionStarGift` : id `4717e8a4` → `f24de7fa` , added `prepaid_upgrade:flags.13?true` , added `prepaid_upgrade_hash:flags.14?string` , added `gift_msg_id:flags.15?int`
* `messageActionStarGiftUnique` : added `prepaid_upgrade:flags.11?true`
* `savedStarGift` : id `1ea646df` → `19a9b572` , added `prepaid_upgrade_hash:flags.16?string`
* `starGiftUnique` : id `3a274d50` → `26a5553e` , added `gift_id:long` , added `value_amount:flags.8?long` , added `value_currency:flags.8?string`
* `starsTransaction` : added `stargift_prepaid_upgrade:flags.25?true`

**Added methods** : `payments.getUniqueStarGiftValueInfo`

**Changed methods**

* `payments.getSavedStarGifts` : added `exclude_upgradable:flags.7?true` , added `exclude_unupgradable:flags.8?true` , removed `exclude_limited:flags.3?true`

**Added types** : `payments.UniqueStarGiftValueInfo`

## Layer 211

2025-08-15 , [telegramdesktop/tdesktop@5cad9a8c](https://raw.githubusercontent.com/telegramdesktop/tdesktop/5cad9a8c441462da96e538266a240694ce59573a/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 210

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 5 | 0 | 7 |
| Methods | 7 | 0 | 3 |
| Types | 3 | 0 |  |

**Added constructors** : `searchPostsFlood` , `stories.albums` , `stories.albumsNotModified` , `storyAlbum` , `webPageAttributeStarGiftCollection`

**Changed constructors**

* `inputInvoiceStarGiftResale` : id `63cbc38c` → `c39f5324` , added `flags:#` , added `ton:flags.0?true`
* `messageActionStarGiftUnique` : id `2e3ae60e` → `34f762f3` , added `resale_amount:flags.8?StarsAmount` , removed `resale_stars:flags.8?long`
* `messages.messagesSlice` : id `3a54685e` → `762b263d` , added `search_flood:flags.3?SearchPostsFlood`
* `starGiftUnique` : id `f63778ae` → `3a274d50` , added `resale_ton_only:flags.7?true` , added `resell_amount:flags.4?Vector<StarsAmount>` , removed `resell_stars:flags.4?long`
* `starsTransaction` : added `posts_search:flags.24?true`
* `storyItem` : id `79b26a24` → `edf164f1` , added `albums:flags.19?Vector<int>`
* `userFull` : id `29de80be` → `7e63ce1f` , added `stars_my_pending_rating:flags2.18?StarsRating` , added `stars_my_pending_rating_date:flags2.18?int`

**Added methods** : `channels.checkSearchPostsFlood` , `stories.createAlbum` , `stories.deleteAlbum` , `stories.getAlbumStories` , `stories.getAlbums` , `stories.reorderAlbums` , `stories.updateAlbum`

**Changed methods**

* `channels.searchPosts` : id `d19f987b` → `f2c4f24d` , added `flags:#` , added `query:flags.1?string` , added `allow_paid_stars:flags.2?long` , `hashtag` from `string` to `flags.0?string`
* `payments.updateStarGiftPrice` : id `3baea4e1` → `edbe6ccb` , added `resell_amount:StarsAmount` , removed `resell_stars:long`
* `stories.sendStory` : id `e4e6694b` → `737fc2ec` , added `albums:flags.8?Vector<int>`

**Added types** : `SearchPostsFlood` , `StoryAlbum` , `stories.Albums`

## Layer 210

2025-07-23 , [telegramdesktop/tdesktop@9b990728](https://raw.githubusercontent.com/telegramdesktop/tdesktop/9b990728f64f142f7ca3ce8e45c147c1680f0733/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 209

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 4 | 0 | 4 |
| Methods | 5 | 0 | 1 |
| Types | 3 | 0 |  |

**Added constructors** : `payments.starGiftCollections` , `payments.starGiftCollectionsNotModified` , `starGiftCollection` , `starsRating`

**Changed constructors**

* `savedStarGift` : id `dfda0499` → `1ea646df` , added `collection_id:flags.15?Vector<int>`
* `starGift` : id `7f853c12` → `00bcff5b` , added `require_premium:flags.7?true` , added `limited_per_user:flags.8?true` , added `per_user_total:flags.8?int` , added `per_user_remains:flags.8?int`
* `starGiftUnique` : added `require_premium:flags.6?true`
* `userFull` : id `99e78045` → `29de80be` , added `stars_rating:flags2.17?StarsRating`

**Added methods** : `payments.createStarGiftCollection` , `payments.deleteStarGiftCollection` , `payments.getStarGiftCollections` , `payments.reorderStarGiftCollections` , `payments.updateStarGiftCollection`

**Changed methods**

* `payments.getSavedStarGifts` : id `23830de9` → `a319e569` , added `collection_id:flags.6?int`

**Added types** : `StarGiftCollection` , `StarsRating` , `payments.StarGiftCollections`

## Layer 209

2025-07-14 , [telegramdesktop/tdesktop@1c41e01f](https://raw.githubusercontent.com/telegramdesktop/tdesktop/1c41e01f0d9e359b58b1e57e594cff4f24eaccfe/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 208

No declaration changed

## Layer 208

2025-07-11 , [telegramdesktop/tdesktop@23f5102f](https://raw.githubusercontent.com/telegramdesktop/tdesktop/23f5102f1b3e34b0736277057179fb924bb7aa06/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 207

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 0 | 2 |
| Methods | 0 | 0 | 0 |
| Types | 0 | 0 |  |

**Changed constructors**

* `inputReplyToMessage` : id `b07038b0` → `869fbe10` , added `todo_item_id:flags.6?int`
* `messageReplyHeader` : id `afbc09db` → `6917560b` , added `todo_item_id:flags.11?int`

## Layer 207

2025-07-04 , [telegramdesktop/tdesktop@f0aca45b](https://raw.githubusercontent.com/telegramdesktop/tdesktop/f0aca45b113f934408a8679ec629c29190ec1cf0/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 206

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 0 | 3 |
| Methods | 0 | 0 | 0 |
| Types | 0 | 0 |  |

**Changed constructors**

* `payments.starGifts` : id `901689ea` → `2ed82995` , added `chats:Vector<Chat>` , added `users:Vector<User>`
* `starGift` : id `c62aca28` → `7f853c12` , added `released_by:flags.6?Peer`
* `starGiftUnique` : id `6411db89` → `f63778ae` , added `released_by:flags.5?Peer`

## Layer 206

2025-07-01 , [telegramdesktop/tdesktop@a147c0fb](https://raw.githubusercontent.com/telegramdesktop/tdesktop/a147c0fb4fd3c5e82093f62d9525bc8f175d6cbb/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 205

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 8 | 8 | 6 |
| Methods | 1 | 3 | 9 |
| Types | 1 | 5 |  |

**Added constructors** : `inputStickerSetTonGifts` , `messageActionGiftTon` , `messageActionSuggestedPostApproval` , `messageActionSuggestedPostRefund` , `messageActionSuggestedPostSuccess` , `starsTonAmount` , `suggestedPost` , `updateMonoForumNoPaidException`

**Removed constructors** : `broadcastRevenueBalances` , `broadcastRevenueTransactionProceeds` , `broadcastRevenueTransactionRefund` , `broadcastRevenueTransactionWithdrawal` , `stats.broadcastRevenueStats` , `stats.broadcastRevenueTransactions` , `stats.broadcastRevenueWithdrawalUrl` , `updateBroadcastRevenueTransactions`

**Changed constructors**

* `channelFull` : id `52d6806b` → `e07429de` , added `send_paid_messages_stars:flags2.21?long`
* `chatAdminRights` : added `manage_direct_messages:flags.17?true`
* `draftMessage` : id `2d65321f` → `96eaa5eb` , added `suggested_post:flags.8?SuggestedPost`
* `message` : id `eabcdd4d` → `9815cec8` , added `paid_suggested_post_stars:flags2.8?true` , added `paid_suggested_post_ton:flags2.9?true` , added `suggested_post:flags2.7?SuggestedPost`
* `payments.starsRevenueStats` : id `c92bb73b` → `6c207376` , added `flags:#` , added `top_hours_graph:flags.0?StatsGraph`
* `starsTransaction` : id `a39fd94a` → `13659eb0` , added `amount:StarsAmount` , added `ads_proceeds_from_date:flags.23?int` , added `ads_proceeds_to_date:flags.23?int` , removed `stars:StarsAmount`

**Added methods** : `messages.toggleSuggestedPostApproval`

**Removed methods** : `stats.getBroadcastRevenueStats` , `stats.getBroadcastRevenueTransactions` , `stats.getBroadcastRevenueWithdrawalUrl`

**Changed methods**

* `messages.forwardMessages` : id `38f0188c` → `978928ca` , added `suggested_post:flags.23?SuggestedPost`
* `messages.saveDraft` : id `d372c5ce` → `54ae308e` , added `suggested_post:flags.8?SuggestedPost`
* `messages.sendMedia` : id `a550cd78` → `ac55d9c1` , added `suggested_post:flags.22?SuggestedPost`
* `messages.sendMessage` : id `fbf2340a` → `fe05dc9a` , added `suggested_post:flags.22?SuggestedPost`
* `payments.getStarsRevenueStats` : added `ton:flags.1?true`
* `payments.getStarsRevenueWithdrawalUrl` : id `13bbe8b3` → `2433dc92` , added `flags:#` , added `ton:flags.0?true` , added `amount:flags.1?long` , removed `stars:long`
* `payments.getStarsStatus` : id `104fcfa7` → `4ea9b3bf` , added `flags:#` , added `ton:flags.0?true`
* `payments.getStarsTransactions` : added `ton:flags.4?true`
* `payments.getStarsTransactionsByID` : id `27842d2e` → `2dca16b8` , added `flags:#` , added `ton:flags.0?true`

**Added types** : `SuggestedPost`

**Removed types** : `BroadcastRevenueBalances` , `BroadcastRevenueTransaction` , `stats.BroadcastRevenueStats` , `stats.BroadcastRevenueTransactions` , `stats.BroadcastRevenueWithdrawalUrl`

## Layer 205

2025-06-27 , [telegramdesktop/tdesktop@06db13a0](https://raw.githubusercontent.com/telegramdesktop/tdesktop/06db13a0ab703aee5323052ae63ec196d9604f2b/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 204

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 7 | 0 | 4 |
| Methods | 3 | 1 | 2 |
| Types | 3 | 0 |  |

**Added constructors** : `inputMediaTodo` , `messageActionTodoAppendTasks` , `messageActionTodoCompletions` , `messageMediaToDo` , `todoCompletion` , `todoItem` , `todoList`

**Changed constructors**

* `messageService` : id `d3d28540` → `7a800e0a` , added `saved_peer_id:flags.28?Peer`
* `messages.sponsoredMessages` : id `c9ee1d87` → `ffda656d` , added `start_delay:flags.1?int` , added `between_delay:flags.2?int`
* `monoForumDialog` : added `nopaid_messages_exception:flags.4?true`
* `sponsoredMessage` : id `4d93a990` → `7dbf8673` , added `min_display_duration:flags.15?int` , added `max_display_duration:flags.15?int`

**Added methods** : `account.toggleNoPaidMessagesException` , `messages.appendTodoList` , `messages.toggleTodoCompleted`

**Removed methods** : `account.addNoPaidMessagesException`

**Changed methods**

* `account.getPaidMessagesRevenue` : id `f1266f38` → `19ba4a67` , added `flags:#` , added `parent_peer:flags.0?InputPeer`
* `messages.getSponsoredMessages` : id `9bd2f439` → `3d6ce850` , added `flags:#` , added `msg_id:flags.0?int`

**Added types** : `TodoCompletion` , `TodoItem` , `TodoList`

## Layer 204

2025-06-04 , [telegramdesktop/tdesktop@fdce4bad](https://raw.githubusercontent.com/telegramdesktop/tdesktop/fdce4bada78e1a11a119b0d8f67a2faf1982dde2/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 203

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 4 | 0 | 7 |
| Methods | 3 | 0 | 11 |
| Types | 0 | 0 |  |

**Added constructors** : `inputReplyToMonoForum` , `monoForumDialog` , `updateReadMonoForumInbox` , `updateReadMonoForumOutbox`

**Changed constructors**

* `channel` : id `7482147e` → `fe685355` , added `broadcast_messages_allowed:flags2.16?true` , added `monoforum:flags2.17?true` , added `forum_tabs:flags2.19?true` , added `linked_monoforum_id:flags2.18?long`
* `inputReplyToMessage` : id `22c0f6d5` → `b07038b0` , added `monoforum_peer_id:flags.5?InputPeer`
* `messageActionPaidMessagesPrice` : id `bcd71419` → `84b88578` , added `flags:#` , added `broadcast_messages_allowed:flags.0?true`
* `updateChannelReadMessagesContents` : id `ea29055d` → `25f324f7` , added `saved_peer_id:flags.1?Peer`
* `updateDialogUnreadMark` : id `e16459c3` → `b658f23e` , added `saved_peer_id:flags.1?Peer`
* `updateDraftMessage` : id `1b49ec6d` → `edfc111e` , added `saved_peer_id:flags.1?Peer`
* `updateMessageReactions` : id `5e1b3cb8` → `1e297bfa` , added `saved_peer_id:flags.1?Peer`

**Added methods** : `channels.getMessageAuthor` , `messages.getSavedDialogsByID` , `messages.readSavedHistory`

**Changed methods**

* `channels.toggleForum` : id `a4298b29` → `3ff75734` , added `tabs:Bool`
* `channels.updatePaidMessagesPrice` : id `fc84653f` → `4b12327b` , added `flags:#` , added `broadcast_messages_allowed:flags.0?true`
* `messages.deleteSavedHistory` : id `6e98102b` → `4dc5085f` , added `parent_peer:flags.0?InputPeer`
* `messages.forwardMessages` : id `bb9fa475` → `38f0188c` , added `reply_to:flags.22?InputReplyTo`
* `messages.getDialogUnreadMarks` : id `22e24e22` → `21202222` , added `flags:#` , added `parent_peer:flags.0?InputPeer`
* `messages.getSavedDialogs` : id `5381d21a` → `1e91fc99` , added `parent_peer:flags.1?InputPeer`
* `messages.getSavedHistory` : id `3d9a414d` → `998ab009` , added `flags:#` , added `parent_peer:flags.0?InputPeer`
* `messages.getUnreadReactions` : id `3223495b` → `bd7f90ac` , added `saved_peer_id:flags.1?InputPeer`
* `messages.markDialogUnread` : id `c286d98f` → `8c5006f8` , added `parent_peer:flags.1?InputPeer`
* `messages.readReactions` : id `54aa7f8e` → `9ec44f93` , added `saved_peer_id:flags.1?InputPeer`
* `messages.unpinAllMessages` : id `ee22b9a8` → `062dd747` , added `saved_peer_id:flags.1?InputPeer`

## Layer 203

2025-05-05 , [telegramdesktop/tdesktop@3e538b73](https://raw.githubusercontent.com/telegramdesktop/tdesktop/3e538b732a0775b7f3428595f960f89ddb70cdc4/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 202

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 10 | 0 | 8 |
| Methods | 3 | 0 | 1 |
| Types | 5 | 0 |  |

**Added constructors** : `channelAdminLogEventActionToggleAutotranslation` , `inputInvoiceStarGiftResale` , `inputSavedStarGiftSlug` , `payments.resaleStarGifts` , `pendingSuggestion` , `starGiftAttributeCounter` , `starGiftAttributeIdBackdrop` , `starGiftAttributeIdModel` , `starGiftAttributeIdPattern` , `stories.canSendStoryCount`

**Changed constructors**

* `channel` : added `autotranslation:flags2.15?true`
* `help.promoData` : id `8c39793f` → `08a4d87a` , added `pending_suggestions:Vector<string>` , added `dismissed_suggestions:Vector<string>` , added `custom_pending_suggestion:flags.4?PendingSuggestion` , `peer` from `Peer` to `flags.3?Peer` , parameters reordered
* `messageActionStarGiftUnique` : id `acdfcb81` → `2e3ae60e` , added `resale_stars:flags.8?long` , added `can_transfer_at:flags.9?int` , added `can_resell_at:flags.10?int`
* `savedStarGift` : id `6056dba5` → `dfda0499` , added `can_transfer_at:flags.13?int` , added `can_resell_at:flags.14?int`
* `starGift` : id `02cc73c8` → `c62aca28` , added `availability_resale:flags.4?long` , added `resell_min_stars:flags.4?long` , added `title:flags.5?string`
* `starGiftAttributeBackdrop` : id `94271762` → `d93d859c` , added `backdrop_id:int`
* `starGiftUnique` : id `5c62d151` → `6411db89` , added `resell_stars:flags.4?long`
* `starsTransaction` : added `stargift_resale:flags.22?true`

**Added methods** : `channels.toggleAutotranslation` , `payments.getResaleStarGifts` , `payments.updateStarGiftPrice`

**Changed methods**

* `stories.canSendStory` : id `c7dfdfdd` → `30eb63f0` , result from `Bool` to `stories.CanSendStoryCount`

**Added types** : `PendingSuggestion` , `StarGiftAttributeCounter` , `StarGiftAttributeId` , `payments.ResaleStarGifts` , `stories.CanSendStoryCount`

## Layer 202

2025-05-01 , [telegramdesktop/tdesktop@2a7aac76](https://raw.githubusercontent.com/telegramdesktop/tdesktop/2a7aac76d965ce52536edb86e21558297860aa0e/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 201

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 6 | 1 | 7 |
| Methods | 5 | 0 | 3 |
| Types | 0 | 0 |  |

**Added constructors** : `inputGroupCallInviteMessage` , `inputGroupCallSlug` , `inputInvoiceBusinessBotTransferStars` , `messageActionConferenceCall` , `phoneCallDiscardReasonMigrateConferenceCall` , `updateGroupCallChainBlocks`

**Removed constructors** : `phoneCallDiscardReasonAllowGroupCall`

**Changed constructors**

* `groupCall` : id `cdf8d3e3` → `553b0ba1` , added `conference:flags.14?true` , added `creator:flags.15?true` , added `invite_link:flags.16?string` , removed `conference_from_call:flags.14?long`
* `phoneCall` : id `3ba5940c` → `30535af5` , added `conference_supported:flags.8?true` , removed `conference_call:flags.8?InputGroupCall`
* `phoneCallAccepted` : id `22fd7181` → `3660c311` , removed `conference_call:flags.8?InputGroupCall`
* `phoneCallDiscarded` : id `f9d25503` → `50ca4de1` , removed `conference_call:flags.8?InputGroupCall`
* `phoneCallRequested` : id `45361c63` → `14b0ed0c` , removed `conference_call:flags.8?InputGroupCall`
* `phoneCallWaiting` : id `eed42858` → `c5226f17` , removed `conference_call:flags.8?InputGroupCall`
* `starsTransaction` : added `business_transfer:flags.21?true`

**Added methods** : `phone.declineConferenceCallInvite` , `phone.deleteConferenceCallParticipants` , `phone.getGroupCallChainBlocks` , `phone.inviteConferenceCallParticipant` , `phone.sendConferenceCallBroadcast`

**Changed methods**

* `phone.createConferenceCall` : id `dfc909ab` → `7d0444bb` , added `flags:#` , added `muted:flags.0?true` , added `video_stopped:flags.2?true` , added `join:flags.3?true` , added `random_id:int` , added `public_key:flags.3?int256` , added `block:flags.3?bytes` , added `params:flags.3?DataJSON` , removed `peer:InputPhoneCall` , removed `key_fingerprint:long` , result from `phone.PhoneCall` to `Updates`
* `phone.joinGroupCall` : id `d61e1df3` → `8fb53057` , added `public_key:flags.3?int256` , added `block:flags.3?bytes` , removed `key_fingerprint:flags.3?long`
* `phone.requestCall` : id `a6c4600c` → `42ff96ed` , removed `conference_call:flags.1?InputGroupCall`

## Layer 201

2025-03-26 , [telegramdesktop/tdesktop@e3c3a685](https://raw.githubusercontent.com/telegramdesktop/tdesktop/e3c3a685661a4c76be735c293efdb47c9e2d2361/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 200

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 10 | 0 | 4 |
| Methods | 2 | 1 | 4 |
| Types | 4 | 0 |  |

**Added constructors** : `auth.sentCodePaymentRequired` , `businessBotRights` , `contacts.sponsoredPeers` , `contacts.sponsoredPeersEmpty` , `disallowedGiftsSettings` , `inputStorePaymentAuthCode` , `messageActionPaidMessagesPrice` , `messageActionPaidMessagesRefunded` , `sponsoredPeer` , `updateSentPhoneCode`

**Changed constructors**

* `botBusinessConnection` : id `896433b4` → `8f34b2f5` , added `rights:flags.2?BusinessBotRights` , removed `can_reply:flags.0?true`
* `connectedBot` : id `bd068601` → `cd64636c` , added `rights:BusinessBotRights` , removed `can_reply:flags.0?true`
* `globalPrivacySettings` : id `c9d8df1c` → `fe41b34f` , added `display_gifts_button:flags.7?true` , added `disallowed_gifts:flags.6?DisallowedGiftsSettings`
* `userFull` : id `d2234ea0` → `99e78045` , added `display_gifts_button:flags2.16?true` , added `disallowed_gifts:flags2.15?DisallowedGiftsSettings`

**Added methods** : `contacts.getSponsoredPeers` , `payments.canPurchaseStore`

**Removed methods** : `payments.canPurchasePremium`

**Changed methods**

* `account.updateConnectedBot` : id `43d8521d` → `66a08c7e` , added `rights:flags.0?BusinessBotRights` , removed `can_reply:flags.0?true`
* `messages.clickSponsoredMessage` : id `0f093465` → `8235057e` , removed `peer:InputPeer`
* `messages.reportSponsoredMessage` : id `1af3dbb8` → `12cbf0c4` , removed `peer:InputPeer`
* `messages.viewSponsoredMessage` : id `673ad8f1` → `269e3643` , removed `peer:InputPeer`

**Added types** : `BusinessBotRights` , `DisallowedGiftsSettings` , `SponsoredPeer` , `contacts.SponsoredPeers`

## Layer 200

2025-03-07 , [telegramdesktop/tdesktop@63fdc1f8](https://raw.githubusercontent.com/telegramdesktop/tdesktop/63fdc1f8763bb76ad1fb1e24d441bcfca57299e8/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 199

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 7 | 1 | 10 |
| Methods | 5 | 1 | 5 |
| Types | 2 | 1 |  |

**Added constructors** : `account.paidMessagesRevenue` , `inputInvoicePremiumGiftStars` , `inputPrivacyKeyNoPaidMessages` , `privacyKeyNoPaidMessages` , `requirementToContactEmpty` , `requirementToContactPaidMessages` , `requirementToContactPremium`

**Removed constructors** : `premiumGiftOption`

**Changed constructors**

* `channel` : id `e00998b7` → `7482147e` , added `send_paid_messages_stars:flags2.14?long`
* `channelFull` : added `paid_messages_available:flags2.20?true`
* `globalPrivacySettings` : id `734c4ccb` → `c9d8df1c` , added `noncontact_peers_paid_stars:flags.5?long`
* `message` : id `96fdbbe9` → `eabcdd4d` , added `paid_message_stars:flags2.6?long`
* `messageActionGiftCode` : `unclaimed` from `flags.2?true` to `flags.5?true`
* `peerSettings` : id `acd66c5e` → `f47741f7` , added `charge_paid_message_stars:flags.14?long` , added `registration_month:flags.15?string` , added `phone_country:flags.16?string` , added `name_change_date:flags.17?int` , added `photo_change_date:flags.18?int`
* `savedStarGift` : added `pinned_to_top:flags.12?true`
* `starsTransaction` : id `64dfc926` → `a39fd94a` , added `paid_messages:flags.19?int` , added `premium_gift_months:flags.20?int`
* `user` : id `4b46c37e` → `020b1422` , added `send_paid_messages_stars:flags2.15?long`
* `userFull` : id `4d975bbc` → `d2234ea0` , added `send_paid_messages_stars:flags2.14?long` , removed `premium_gifts:flags.19?Vector<PremiumGiftOption>`

**Added methods** : `account.addNoPaidMessagesException` , `account.getPaidMessagesRevenue` , `channels.updatePaidMessagesPrice` , `payments.toggleStarGiftsPinnedToTop` , `users.getRequirementsToContact`

**Removed methods** : `users.getIsPremiumRequiredToContact`

**Changed methods**

* `messages.forwardMessages` : id `6d74da08` → `bb9fa475` , added `allow_paid_stars:flags.21?long`
* `messages.sendInlineBotResult` : id `3ebee86a` → `c0cf7646` , added `allow_paid_stars:flags.21?long`
* `messages.sendMedia` : id `7852834e` → `a550cd78` , added `allow_paid_stars:flags.21?long`
* `messages.sendMessage` : id `983f9745` → `fbf2340a` , added `allow_paid_stars:flags.21?long`
* `messages.sendMultiMedia` : id `37b74355` → `1bf89d74` , added `allow_paid_stars:flags.21?long`

**Added types** : `RequirementToContact` , `account.PaidMessagesRevenue`

**Removed types** : `PremiumGiftOption`

## Layer 199

2025-02-12 , [telegramdesktop/tdesktop@f9abef9e](https://raw.githubusercontent.com/telegramdesktop/tdesktop/f9abef9e0538e54fcf11e981726f7da6bfefcf2e/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 198

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 3 | 0 | 2 |
| Methods | 1 | 0 | 3 |
| Types | 1 | 0 |  |

**Added constructors** : `paidReactionPrivacyAnonymous` , `paidReactionPrivacyDefault` , `paidReactionPrivacyPeer`

**Changed constructors**

* `starGiftUnique` : id `f2fe7e4a` → `5c62d151` , added `gift_address:flags.3?string`
* `updatePaidReactionPrivacy` : id `51ca7aec` → `8b725fce` , `private` from `Bool` to `PaidReactionPrivacy`

**Added methods** : `invokeWithReCaptcha`

**Changed methods**

* `channels.getSendAs` : id `0dc770ee` → `e785a43f` , added `flags:#` , added `for_paid_reactions:flags.0?true`
* `messages.sendPaidReaction` : id `9dd6a67b` → `58bbcb50` , `private` from `flags.0?Bool` to `flags.0?PaidReactionPrivacy`
* `messages.togglePaidReactionPrivacy` : id `849ad397` → `435885b5` , `private` from `Bool` to `PaidReactionPrivacy`

**Added types** : `PaidReactionPrivacy`

## Layer 198

2025-02-12 , [telegramdesktop/tdesktop@107f329b](https://raw.githubusercontent.com/telegramdesktop/tdesktop/107f329b4f606704dbd8ea07d76b06d4ffb6b3ad/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 197

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 7 | 3 | 14 |
| Methods | 5 | 2 | 5 |
| Types | 4 | 2 |  |

**Added constructors** : `emojiStatusCollectible` , `inputEmojiStatusCollectible` , `inputSavedStarGiftChat` , `inputSavedStarGiftUser` , `payments.savedStarGifts` , `payments.starGiftWithdrawalUrl` , `savedStarGift`

**Removed constructors** : `emojiStatusUntil` , `payments.userStarGifts` , `userStarGift`

**Changed constructors**

* `channelFull` : id `9ff3b858` → `52d6806b` , added `stargifts_available:flags2.19?true` , added `stargifts_count:flags2.18?int`
* `emojiStatus` : id `929b619d` → `e7ff068a` , added `flags:#` , added `until:flags.0?int`
* `inputInvoiceStarGift` : id `25d8c1d8` → `e8625e92` , added `peer:InputPeer` , removed `user_id:InputUser`
* `inputInvoiceStarGiftTransfer` : id `ae3ba9ed` → `4a5f5bd9` , added `stargift:InputSavedStarGift` , removed `msg_id:int` , `to_id` from `InputUser` to `InputPeer`
* `inputInvoiceStarGiftUpgrade` : id `5ebe7262` → `4d818d5d` , added `stargift:InputSavedStarGift` , removed `msg_id:int`
* `inputMediaDocument` : id `33473058` → `a8763ab5` , added `video_cover:flags.3?InputPhoto` , added `video_timestamp:flags.4?int`
* `inputMediaDocumentExternal` : id `fb52dc99` → `779600f9` , added `video_cover:flags.2?InputPhoto` , added `video_timestamp:flags.3?int`
* `inputMediaUploadedDocument` : id `5b38c6c1` → `037c9330` , added `video_cover:flags.6?InputPhoto` , added `video_timestamp:flags.7?int`
* `messageActionStarGift` : id `d8f4f0a7` → `4717e8a4` , added `from_id:flags.11?Peer` , added `peer:flags.12?Peer` , added `saved_id:flags.12?long`
* `messageActionStarGiftUnique` : id `26077b99` → `acdfcb81` , added `from_id:flags.6?Peer` , added `peer:flags.7?Peer` , added `saved_id:flags.7?long`
* `messageMediaDocument` : id `dd570bd5` → `52d8ccd9` , added `video_cover:flags.9?Photo` , added `video_timestamp:flags.10?int`
* `starGiftAttributeOriginalDetails` : id `c02c4f4b` → `e0bff26c` , `sender_id` from `flags.0?long` to `flags.0?Peer` , `recipient_id` from `long` to `Peer`
* `starGiftUnique` : id `3482f322` → `f2fe7e4a` , added `owner_address:flags.2?string` , `owner_id` from `flags.0?long` to `flags.0?Peer`
* `webPage` : added `video_cover_photo:flags.14?true`

**Added methods** : `account.getCollectibleEmojiStatuses` , `payments.getSavedStarGift` , `payments.getSavedStarGifts` , `payments.getStarGiftWithdrawalUrl` , `payments.toggleChatStarGiftNotifications`

**Removed methods** : `payments.getUserStarGift` , `payments.getUserStarGifts`

**Changed methods**

* `messages.forwardMessages` : id `d5039208` → `6d74da08` , added `video_timestamp:flags.20?int`
* `payments.convertStarGift` : id `72770c83` → `74bf076b` , added `stargift:InputSavedStarGift` , removed `msg_id:int`
* `payments.saveStarGift` : id `92fd2aae` → `2a2a697c` , added `stargift:InputSavedStarGift` , removed `msg_id:int`
* `payments.transferStarGift` : id `333fb526` → `7f18176a` , added `stargift:InputSavedStarGift` , removed `msg_id:int` , `to_id` from `InputUser` to `InputPeer`
* `payments.upgradeStarGift` : id `cf4f0781` → `aed6e4f5` , added `stargift:InputSavedStarGift` , removed `msg_id:int`

**Added types** : `InputSavedStarGift` , `SavedStarGift` , `payments.SavedStarGifts` , `payments.StarGiftWithdrawalUrl`

**Removed types** : `UserStarGift` , `payments.UserStarGifts`

## Layer 197

2025-01-22 , [telegramdesktop/tdesktop@ba34d92c](https://raw.githubusercontent.com/telegramdesktop/tdesktop/ba34d92cd3fdb70ccef677dd2c7b39c43294bbb9/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 196

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 4 | 0 | 1 |
| Methods | 1 | 0 | 2 |
| Types | 2 | 0 |  |

**Added constructors** : `mediaAreaStarGift` , `messages.webPagePreview` , `payments.uniqueStarGift` , `webPageAttributeUniqueStarGift`

**Changed constructors**

* `starGiftUnique` : id `6a1407cd` → `3482f322` , added `flags:#` , added `slug:string` , added `owner_name:flags.1?string` , `owner_id` from `long` to `flags.0?long`

**Added methods** : `payments.getUniqueStarGift`

**Changed methods**

* `bots.getBotRecommendations` : id `2855be61` → `a1b70815` , removed `flags:#`
* `messages.getWebPagePreview` : id `8b68b0cc` → `570d6f6f` , result from `MessageMedia` to `messages.WebPagePreview`

**Added types** : `messages.WebPagePreview` , `payments.UniqueStarGift`

## Layer 196

2024-12-31 , [telegramdesktop/tdesktop@6ddf2412](https://raw.githubusercontent.com/telegramdesktop/tdesktop/6ddf241293c48f1efe19070fb086db278b538f8a/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 195

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 14 | 0 | 23 |
| Methods | 8 | 0 | 5 |
| Types | 5 | 0 |  |

**Added constructors** : `botVerification` , `botVerifierSettings` , `inputInvoiceStarGiftTransfer` , `inputInvoiceStarGiftUpgrade` , `messageActionStarGiftUnique` , `payments.starGiftUpgradePreview` , `phoneCallDiscardReasonAllowGroupCall` , `starGiftAttributeBackdrop` , `starGiftAttributeModel` , `starGiftAttributeOriginalDetails` , `starGiftAttributePattern` , `starGiftUnique` , `users.users` , `users.usersSlice`

**Changed constructors**

* `botInfo` : id `36607333` → `4d8a0299` , added `verifier_settings:flags.9?BotVerifierSettings`
* `channel` : id `fe4478bd` → `e00998b7` , added `bot_verification_icon:flags2.13?long`
* `channelFull` : id `bbab348d` → `9ff3b858` , added `bot_verification:flags2.17?BotVerification`
* `chatInvite` : id `fe65389d` → `5c9d3702` , added `bot_verification:flags.13?BotVerification`
* `chatlists.chatlistInvite` : id `1dcd839d` → `f10ece2f` , added `title_noanimate:flags.1?true` , `title` from `string` to `TextWithEntities`
* `dialogFilter` : id `5fb5523b` → `aa472651` , added `title_noanimate:flags.28?true` , `title` from `string` to `TextWithEntities`
* `dialogFilterChatlist` : id `9fe28ea4` → `96537bd7` , added `title_noanimate:flags.28?true` , `title` from `string` to `TextWithEntities`
* `groupCall` : id `d597650c` → `cdf8d3e3` , added `conference_from_call:flags.14?long`
* `inputInvoiceStarGift` : added `include_upgrade:flags.2?true`
* `message` : id `94345242` → `96fdbbe9` , added `report_delivery_until_date:flags2.5?int`
* `messageActionStarGift` : id `08557637` → `d8f4f0a7` , added `upgraded:flags.5?true` , added `refunded:flags.9?true` , added `can_upgrade:flags.10?true` , added `upgrade_msg_id:flags.5?int` , added `upgrade_stars:flags.8?long`
* `messageService` : id `2b085862` → `d3d28540` , added `reactions_are_possible:flags.9?true` , added `reactions:flags.20?MessageReactions`
* `phoneCall` : id `30535af5` → `3ba5940c` , added `conference_call:flags.8?InputGroupCall`
* `phoneCallAccepted` : id `3660c311` → `22fd7181` , added `conference_call:flags.8?InputGroupCall`
* `phoneCallDiscarded` : id `50ca4de1` → `f9d25503` , added `conference_call:flags.8?InputGroupCall`
* `phoneCallRequested` : id `14b0ed0c` → `45361c63` , added `conference_call:flags.8?InputGroupCall`
* `phoneCallWaiting` : id `c5226f17` → `eed42858` , added `conference_call:flags.8?InputGroupCall`
* `starGift` : id `49c577cd` → `02cc73c8` , added `upgrade_stars:flags.3?long`
* `starsTransaction` : added `stargift_upgrade:flags.18?true`
* `updateGroupCall` : id `14b24500` → `97d64341` , added `flags:#` , `chat_id` from `long` to `flags.0?long`
* `user` : id `83314fca` → `4b46c37e` , added `bot_verification_icon:flags2.14?long`
* `userFull` : id `979d2376` → `4d975bbc` , added `bot_verification:flags2.12?BotVerification`
* `userStarGift` : id `eea49a6e` → `325835e1` , added `refunded:flags.9?true` , added `can_upgrade:flags.10?true` , added `upgrade_stars:flags.6?long` , added `can_export_at:flags.7?int` , added `transfer_stars:flags.8?long`

**Added methods** : `bots.getBotRecommendations` , `bots.setCustomVerification` , `messages.reportMessagesDelivery` , `payments.getStarGiftUpgradePreview` , `payments.getUserStarGift` , `payments.transferStarGift` , `payments.upgradeStarGift` , `phone.createConferenceCall`

**Changed methods**

* `messages.searchGlobal` : added `groups_only:flags.2?true` , added `users_only:flags.3?true`
* `payments.convertStarGift` : id `0421e027` → `72770c83` , removed `user_id:InputUser`
* `payments.saveStarGift` : id `87acf08e` → `92fd2aae` , removed `user_id:InputUser`
* `phone.joinGroupCall` : id `b132ff7b` → `d61e1df3` , added `key_fingerprint:flags.3?long`
* `phone.requestCall` : id `42ff96ed` → `a6c4600c` , added `conference_call:flags.1?InputGroupCall`

**Added types** : `BotVerification` , `BotVerifierSettings` , `StarGiftAttribute` , `payments.StarGiftUpgradePreview` , `users.Users`

## Layer 195

2024-12-04 , [telegramdesktop/tdesktop@51ddfbc3](https://raw.githubusercontent.com/telegramdesktop/tdesktop/51ddfbc340b5006362653bf1b2b5484be2ee06af/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 194

The two layers come from different sources ( tdlib/td and telegramdesktop/tdesktop ) , only their API declarations are compared and a few of the differences can be specific to the client and not to the layer

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 8 | 0 | 5 |
| Methods | 8 | 0 | 1 |
| Types | 7 | 0 |  |

**Added constructors** : `connectedBotStarRef` , `messages.foundStickers` , `messages.foundStickersNotModified` , `null` , `payments.connectedStarRefBots` , `payments.suggestedStarRefBots` , `starRefProgram` , `starsAmount`

**Changed constructors**

* `payments.starsStatus` : id `bbfa316c` → `6c9ce8ed` , `balance` from `long` to `StarsAmount`
* `starsRevenueStatus` : id `79342946` → `febe5491` , `current_balance` from `long` to `StarsAmount` , `available_balance` from `long` to `StarsAmount` , `overall_revenue` from `long` to `StarsAmount`
* `starsTransaction` : id `35d4f276` → `64dfc926` , added `starref_commission_permille:flags.16?int` , added `starref_peer:flags.17?Peer` , added `starref_amount:flags.17?StarsAmount` , `stars` from `long` to `StarsAmount`
* `updateStarsBalance` : id `0fb85198` → `4e80a379` , `balance` from `long` to `StarsAmount`
* `userFull` : id `1f58e369` → `979d2376` , added `starref_program:flags2.11?StarRefProgram`

**Added methods** : `bots.getAdminedBots` , `bots.updateStarRefProgram` , `messages.searchStickers` , `payments.connectStarRefBot` , `payments.editConnectedStarRefBot` , `payments.getConnectedStarRefBot` , `payments.getConnectedStarRefBots` , `payments.getSuggestedStarRefBots`

**Changed methods**

* `contacts.resolveUsername` : id `f93ccba3` → `725afbbc` , added `flags:#` , added `referer:flags.0?string`

**Added types** : `ConnectedBotStarRef` , `Null` , `StarRefProgram` , `StarsAmount` , `messages.FoundStickers` , `payments.ConnectedStarRefBots` , `payments.SuggestedStarRefBots`

## Layer 194

2024-11-17 , [tdlib/td@679c7f95](https://raw.githubusercontent.com/tdlib/td/679c7f95258ff0729b1be652edff01673c512508/td/generate/scheme/telegram_api.tl) , compared with layer 193

The two layers come from different sources ( telegramdesktop/tdesktop and tdlib/td ) , only their API declarations are compared and a few of the differences can be specific to the client and not to the layer

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 2 | 2 |
| Methods | 0 | 0 | 1 |
| Types | 0 | 1 |  |

**Removed constructors** : `null` , `updateBotSubscriptionExpire`

**Changed constructors**

* `messageActionPaymentSent` : id `96163f56` → `c624b16e` , added `subscription_until_date:flags.4?int`
* `messageActionPaymentSentMe` : id `8f31b327` → `ffa00ccc` , added `subscription_until_date:flags.4?int`

**Changed methods**

* `payments.botCancelStarsSubscription` : id `57f9ece6` → `6dfa0622` , removed `invoice_slug:flags.1?string` , `charge_id` from `flags.2?string` to `string`

**Removed types** : `Null`

## Layer 193

2024-11-17 , [telegramdesktop/tdesktop@572c074c](https://raw.githubusercontent.com/telegramdesktop/tdesktop/572c074c4245d656edbdde8b441d0c0691a29e7c/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 192

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 10 | 0 | 7 |
| Methods | 6 | 0 | 4 |
| Types | 3 | 0 |  |

**Added constructors** : `botAppSettings` , `inputPrivacyKeyStarGiftsAutoSave` , `inputPrivacyValueAllowBots` , `inputPrivacyValueDisallowBots` , `messages.botPreparedInlineMessage` , `messages.preparedInlineMessage` , `privacyKeyStarGiftsAutoSave` , `privacyValueAllowBots` , `privacyValueDisallowBots` , `updateBotSubscriptionExpire`

**Changed constructors**

* `botInfo` : id `82437e74` → `36607333` , added `app_settings:flags.8?BotAppSettings`
* `invoice` : id `5db95a15` → `049ee584` , added `subscription_period:flags.11?int`
* `messageActionStarGift` : id `9bb3ef44` → `08557637` , `convert_stars` from `long` to `flags.4?long`
* `starGift` : added `birthday:flags.2?true`
* `starsSubscription` : id `538ecf18` → `2e6eab1a` , added `bot_canceled:flags.7?true` , added `title:flags.4?string` , added `photo:flags.5?WebDocument` , added `invoice_slug:flags.6?string`
* `userFull` : added `bot_can_manage_emoji_status:flags2.10?true`
* `webViewResultUrl` : added `fullscreen:flags.2?true`

**Added methods** : `bots.checkDownloadFileParams` , `bots.toggleUserEmojiStatusPermission` , `bots.updateUserEmojiStatus` , `messages.getPreparedInlineMessage` , `messages.savePreparedInlineMessage` , `payments.botCancelStarsSubscription`

**Changed methods**

* `messages.requestAppWebView` : added `fullscreen:flags.8?true`
* `messages.requestMainWebView` : added `fullscreen:flags.8?true`
* `messages.requestSimpleWebView` : added `fullscreen:flags.8?true`
* `messages.requestWebView` : added `fullscreen:flags.8?true`

**Added types** : `BotAppSettings` , `messages.BotPreparedInlineMessage` , `messages.PreparedInlineMessage`

## Layer 192

2024-10-31 , [telegramdesktop/tdesktop@b9ebb02e](https://raw.githubusercontent.com/telegramdesktop/tdesktop/b9ebb02e72a5e3f4ae403ee3fe832033e1c347ce/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 191

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 0 | 4 |
| Methods | 4 | 4 | 8 |
| Types | 0 | 0 |  |

**Added constructors** : `starsTransactionPeerAPI`

**Changed constructors**

* `message` : added `video_processing_pending:flags2.4?true`
* `starsTransaction` : id `0a9ee4c2` → `35d4f276` , added `floodskip_number:flags.15?int`
* `updateDeleteScheduledMessages` : id `90866cee` → `f2a71983` , added `flags:#` , added `sent_messages:flags.0?Vector<int>`
* `userFull` : added `can_view_revenue:flags2.9?true`

**Added methods** : `messages.clickSponsoredMessage` , `messages.getSponsoredMessages` , `messages.reportSponsoredMessage` , `messages.viewSponsoredMessage`

**Removed methods** : `channels.clickSponsoredMessage` , `channels.getSponsoredMessages` , `channels.reportSponsoredMessage` , `channels.viewSponsoredMessage`

**Changed methods**

* `messages.forwardMessages` : added `allow_paid_floodskip:flags.19?true`
* `messages.sendMedia` : added `allow_paid_floodskip:flags.19?true`
* `messages.sendMessage` : added `allow_paid_floodskip:flags.19?true`
* `messages.sendMultiMedia` : added `allow_paid_floodskip:flags.19?true`
* `stats.getBroadcastRevenueStats` : id `75dfb671` → `f788ee19` , added `peer:InputPeer` , removed `channel:InputChannel`
* `stats.getBroadcastRevenueTransactions` : id `0069280f` → `70990b6d` , added `peer:InputPeer` , removed `channel:InputChannel`
* `stats.getBroadcastRevenueWithdrawalUrl` : id `2a65ef73` → `9df4faad` , added `peer:InputPeer` , removed `channel:InputChannel`
* `stories.searchPosts` : id `6cea116a` → `d1810907` , added `peer:flags.2?InputPeer`

## Layer 191

2024-10-26 , [telegramdesktop/tdesktop@f2a92c91](https://raw.githubusercontent.com/telegramdesktop/tdesktop/f2a92c9122805991855c8da8a83658e3c80db489/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 190

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 0 | 1 |
| Methods | 0 | 0 | 0 |
| Types | 0 | 0 |  |

**Changed constructors**

* `starGift` : id `aea174ee` → `49c577cd` , added `sold_out:flags.1?true` , added `first_sale_date:flags.1?int` , added `last_sale_date:flags.1?int`

## Layer 190

2024-10-14 , [telegramdesktop/tdesktop@db475ef0](https://raw.githubusercontent.com/telegramdesktop/tdesktop/db475ef0b40160b288ceecea7a465e40318ba709/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 189

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 0 | 3 |
| Methods | 0 | 0 | 0 |
| Types | 0 | 0 |  |

**Changed constructors**

* `inputStorePaymentPremiumGiftCode` : id `a3805f3f` → `fb790393` , added `message:flags.1?TextWithEntities`
* `messageActionGiftCode` : id `678c2e09` → `56d03994` , added `message:flags.4?TextWithEntities`
* `messageActionGiftPremium` : id `c83d6aec` → `6c6274fa` , added `message:flags.1?TextWithEntities`

## Layer 189

2024-10-04 , [telegramdesktop/tdesktop@00215622](https://raw.githubusercontent.com/telegramdesktop/tdesktop/00215622cc83f3f92edf0ba2fb9317f060b5103e/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 188

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 12 | 0 | 2 |
| Methods | 4 | 0 | 3 |
| Types | 6 | 0 |  |

**Added constructors** : `inputInvoiceStarGift` , `messageActionStarGift` , `messageReportOption` , `payments.paymentFormStarGift` , `payments.starGifts` , `payments.starGiftsNotModified` , `payments.userStarGifts` , `reportResultAddComment` , `reportResultChooseOption` , `reportResultReported` , `starGift` , `userStarGift`

**Changed constructors**

* `starsTransaction` : id `ee7522d5` → `0a9ee4c2` , added `stargift:flags.14?StarGift`
* `userFull` : id `cc997720` → `1f58e369` , added `stargifts_count:flags2.8?int`

**Added methods** : `payments.convertStarGift` , `payments.getStarGifts` , `payments.getUserStarGifts` , `payments.saveStarGift`

**Changed methods**

* `messages.report` : id `8953ab4e` → `fc78af9b` , added `option:bytes` , removed `reason:ReportReason` , result from `Bool` to `ReportResult`
* `payments.sendStarsForm` : id `02bb731d` → `7998c914` , removed `flags:#`
* `stories.report` : id `1923fa8c` → `19d8eb45` , added `option:bytes` , removed `reason:ReportReason` , result from `Bool` to `ReportResult`

**Added types** : `MessageReportOption` , `ReportResult` , `StarGift` , `UserStarGift` , `payments.StarGifts` , `payments.UserStarGifts`

## Layer 188

2024-09-19 , [telegramdesktop/tdesktop@a2fad84d](https://raw.githubusercontent.com/telegramdesktop/tdesktop/a2fad84dae64716bb812d5826b89f43722218c1d/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 187

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 0 | 2 |
| Methods | 0 | 0 | 1 |
| Types | 0 | 0 |  |

**Added constructors** : `keyboardButtonCopy`

**Changed constructors**

* `documentAttributeVideo` : id `17399fad` → `43c57c48` , added `video_codec:flags.5?string`
* `messageMediaDocument` : id `4cf4d72d` → `dd570bd5` , added `alt_documents:flags.5?Vector<Document>` , removed `alt_document:flags.5?Document`

**Changed methods**

* `channels.clickSponsoredMessage` : id `18afbc93` → `01445d75` , added `flags:#` , added `media:flags.0?true` , added `fullscreen:flags.1?true`

## Layer 187

2024-09-06 , [telegramdesktop/tdesktop@267a73f3](https://raw.githubusercontent.com/telegramdesktop/tdesktop/267a73f3555276608b506eecf8e16813be2fbfcc/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 186

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 8 | 0 | 10 |
| Methods | 2 | 0 | 1 |
| Types | 2 | 0 |  |

**Added constructors** : `channelAdminLogEventActionParticipantSubExtend` , `inputStorePaymentStarsGiveaway` , `messageActionPrizeStars` , `prepaidStarsGiveaway` , `starsGiveawayOption` , `starsGiveawayWinnersOption` , `updateBotPurchasedPaidMedia` , `updatePaidReactionPrivacy`

**Changed constructors**

* `boost` : id `2a1c8c71` → `4b3e14d6` , added `stars:flags.6?long`
* `broadcastRevenueBalances` : id `8438f1c6` → `c3ff71e7` , added `flags:#` , added `withdrawal_enabled:flags.0?true`
* `channelAdminLogEventsFilter` : added `sub_extend:flags.18?true`
* `inputMediaPaidMedia` : id `aa661fc3` → `c4103386` , added `flags:#` , added `payload:flags.0?string`
* `messageActionGiveawayLaunch` : id `332ba9ed` → `a80f51e4` , added `flags:#` , added `stars:flags.0?long`
* `messageActionGiveawayResults` : id `2a9fadc5` → `87e2f155` , added `flags:#` , added `stars:flags.0?true`
* `messageMediaGiveaway` : id `daad85b0` → `aa073beb` , added `stars:flags.5?long` , `months` from `int` to `flags.4?int`
* `messageMediaGiveawayResults` : id `c6991068` → `ceaa3ea1` , added `stars:flags.5?long` , `months` from `int` to `flags.4?int`
* `payments.giveawayInfoResults` : id `00cd5570` → `e175e66f` , added `stars_prize:flags.4?long` , `gift_code_slug` from `flags.0?string` to `flags.3?string` , `activated_count` from `int` to `flags.2?int`
* `starsTransaction` : id `433aeb2b` → `ee7522d5` , added `giveaway_post_id:flags.13?int`

**Added methods** : `messages.getPaidReactionPrivacy` , `payments.getStarsGiveawayOptions`

**Changed methods**

* `messages.sendPaidReaction` : id `25c8fe3e` → `9dd6a67b` , `private` from `flags.0?true` to `flags.0?Bool` , parameters reordered

**Added types** : `StarsGiveawayOption` , `StarsGiveawayWinnersOption`

## Layer 186

2024-08-14 , [telegramdesktop/tdesktop@56959398](https://raw.githubusercontent.com/telegramdesktop/tdesktop/56959398e289c8858d2ceee7fe36d8baf7b3ef6c/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 185

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 7 | 0 | 11 |
| Methods | 5 | 0 | 5 |
| Types | 3 | 0 |  |

**Added constructors** : `channelAdminLogEventActionToggleSignatureProfiles` , `inputFileStoryDocument` , `inputInvoiceChatInviteSubscription` , `messageReactor` , `reactionPaid` , `starsSubscription` , `starsSubscriptionPricing`

**Changed constructors**

* `botInfo` : id `8f300b57` → `82437e74` , added `privacy_policy_url:flags.7?string`
* `channel` : id `0aadfc8f` → `fe4478bd` , added `signature_profiles:flags2.12?true` , added `subscription_until_date:flags2.11?int`
* `channelFull` : added `paid_reactions_available:flags2.16?true`
* `channelParticipant` : id `c00c07c0` → `cb397619` , added `flags:#` , added `subscription_until_date:flags.0?int`
* `channelParticipantSelf` : id `35a8bfa7` → `4f607bef` , added `subscription_until_date:flags.1?int`
* `chatInvite` : id `cde0ec40` → `fe65389d` , added `can_refulfill_subscription:flags.11?true` , added `subscription_pricing:flags.10?StarsSubscriptionPricing` , added `subscription_form_id:flags.12?long`
* `chatInviteExported` : id `0ab4a819` → `a22cbd96` , added `subscription_expired:flags.10?int` , added `subscription_pricing:flags.9?StarsSubscriptionPricing`
* `messageReactions` : id `4f2b9479` → `0a339f0b` , added `top_reactors:flags.4?Vector<MessageReactor>`
* `payments.starsStatus` : id `8cf4ee60` → `bbfa316c` , added `subscriptions:flags.1?Vector<StarsSubscription>` , added `subscriptions_next_offset:flags.2?string` , added `subscriptions_missing_balance:flags.4?long` , `history` from `Vector<StarsTransaction>` to `flags.3?Vector<StarsTransaction>`
* `sponsoredMessage` : id `bdedf566` → `4d93a990` , added `media:flags.14?MessageMedia`
* `starsTransaction` : id `2db5418f` → `433aeb2b` , added `reaction:flags.11?true` , added `subscription_period:flags.12?int`

**Added methods** : `messages.sendPaidReaction` , `messages.togglePaidReactionPrivacy` , `payments.changeStarsSubscription` , `payments.fulfillStarsSubscription` , `payments.getStarsSubscriptions`

**Changed methods**

* `channels.toggleSignatures` : id `1f69b606` → `418d549c` , added `flags:#` , added `signatures_enabled:flags.0?true` , added `profiles_enabled:flags.1?true` , removed `enabled:Bool`
* `messages.exportChatInvite` : id `a02ce5d5` → `a455de90` , added `subscription_pricing:flags.5?StarsSubscriptionPricing`
* `messages.getChatInviteImporters` : added `subscription_expired:flags.3?true`
* `messages.setChatAvailableReactions` : id `5a150bd4` → `864b2581` , added `paid_enabled:flags.1?Bool`
* `payments.getStarsTransactions` : id `97938d5a` → `69da4557` , added `subscription_id:flags.3?string`

**Added types** : `MessageReactor` , `StarsSubscription` , `StarsSubscriptionPricing`

## Layer 185

2024-07-31 , [telegramdesktop/tdesktop@5c797d1f](https://raw.githubusercontent.com/telegramdesktop/tdesktop/5c797d1f316f7e9cca5a3a18f7b9712b22c9df3f/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 184

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 9 | 1 | 5 |
| Methods | 9 | 0 | 1 |
| Types | 4 | 0 |  |

**Added constructors** : `botPreviewMedia` , `bots.popularAppBots` , `bots.previewInfo` , `inputStorePaymentStarsGift` , `inputStorePaymentStarsTopup` , `mediaAreaWeather` , `messageActionGiftStars` , `starsGiftOption` , `topPeerCategoryBotsApp`

**Removed constructors** : `inputStorePaymentStars`

**Changed constructors**

* `botInfo` : added `has_preview_medias:flags.6?true`
* `documentAttributeVideo` : id `d38ff1c2` → `17399fad` , added `video_start_ts:flags.4?double`
* `inputInvoiceStars` : id `1da33ad8` → `65f00ce3` , added `purpose:InputStorePaymentPurpose` , removed `option:StarsTopupOption`
* `starsTransaction` : added `gift:flags.10?true`
* `user` : id `215c4438` → `83314fca` , added `bot_has_main_app:flags2.13?true` , added `bot_active_users:flags2.12?int`

**Added methods** : `bots.addPreviewMedia` , `bots.deletePreviewMedia` , `bots.editPreviewMedia` , `bots.getPopularAppBots` , `bots.getPreviewInfo` , `bots.getPreviewMedias` , `bots.reorderPreviewMedias` , `messages.requestMainWebView` , `payments.getStarsGiftOptions`

**Changed methods**

* `contacts.getTopPeers` : added `bots_app:flags.16?true`

**Added types** : `BotPreviewMedia` , `StarsGiftOption` , `bots.PopularAppBots` , `bots.PreviewInfo`

## Layer 184

2024-07-17 , [telegramdesktop/tdesktop@c6e1cf63](https://raw.githubusercontent.com/telegramdesktop/tdesktop/c6e1cf639e16249ab811b153b8e956740403851a/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 183

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 0 | 1 |
| Methods | 0 | 0 | 0 |
| Types | 0 | 0 |  |

**Added constructors** : `messageActionPaymentRefunded`

**Changed constructors**

* `channelFull` : added `can_view_stars_revenue:flags2.15?true`

## Layer 183

2024-06-30 , [telegramdesktop/tdesktop@65f7bdb9](https://raw.githubusercontent.com/telegramdesktop/tdesktop/65f7bdb91411e5f03fb97df7b5f1f5b3adb01069/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 182

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 5 | 2 | 5 |
| Methods | 2 | 0 | 3 |
| Types | 2 | 2 |  |

**Added constructors** : `inputMediaPaidMedia` , `inputStarsTransaction` , `messageMediaPaidMedia` , `payments.starsRevenueAdsAccountUrl` , `starsTransactionPeerAds`

**Removed constructors** : `appWebViewResultUrl` , `simpleWebViewResultUrl`

**Changed constructors**

* `auth.sentCodeTypeFirebaseSms` : id `13c90f17` → `009fd736` , added `play_integrity_project_id:flags.2?long`
* `channelFull` : added `paid_media_allowed:flags2.14?true`
* `starsTransaction` : id `aa00c898` → `2db5418f` , added `bot_payload:flags.7?bytes` , added `msg_id:flags.8?int` , added `extended_media:flags.9?Vector<MessageMedia>`
* `updateMessageExtendedMedia` : id `5a73a98c` → `d5a41724` , `extended_media` from `MessageExtendedMedia` to `Vector<MessageExtendedMedia>`
* `webViewResultUrl` : id `0c14557c` → `4d22ff98` , added `flags:#` , added `fullsize:flags.1?true` , `query_id` from `long` to `flags.0?long`

**Added methods** : `payments.getStarsRevenueAdsAccountUrl` , `payments.getStarsTransactionsByID`

**Changed methods**

* `messages.requestAppWebView` : id `8c5a3b3c` → `53618bce` , added `compact:flags.7?true` , result from `AppWebViewResult` to `WebViewResult`
* `messages.requestSimpleWebView` : id `1a46500a` → `413a3e73` , added `compact:flags.7?true` , result from `SimpleWebViewResult` to `WebViewResult`
* `messages.requestWebView` : added `compact:flags.7?true`

**Added types** : `InputStarsTransaction` , `payments.StarsRevenueAdsAccountUrl`

**Removed types** : `AppWebViewResult` , `SimpleWebViewResult`

## Layer 182

2024-06-30 , [telegramdesktop/tdesktop@fbbcc211](https://raw.githubusercontent.com/telegramdesktop/tdesktop/fbbcc21198fb73138d3ac1dcd782526fa803ba48/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 181

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 9 | 0 | 4 |
| Methods | 3 | 0 | 2 |
| Types | 6 | 0 |  |

**Added constructors** : `foundStory` , `geoPointAddress` , `mediaAreaUrl` , `payments.starsRevenueStats` , `payments.starsRevenueWithdrawalUrl` , `starsRevenueStatus` , `stories.foundStories` , `updateBusinessBotCallbackQuery` , `updateStarsRevenueStatus`

**Changed constructors**

* `draftMessage` : id `3fccf7ef` → `2d65321f` , added `effect:flags.7?long`
* `mediaAreaCoordinates` : id `03d1ea4e` → `cfc9e002` , added `flags:#` , added `radius:flags.0?double`
* `mediaAreaGeoPoint` : id `df8b3b22` → `cad5452d` , added `flags:#` , added `address:flags.0?GeoPointAddress`
* `starsTransaction` : id `cc7079b2` → `aa00c898` , added `pending:flags.4?true` , added `failed:flags.6?true` , added `transaction_date:flags.5?int` , added `transaction_url:flags.5?string`

**Added methods** : `payments.getStarsRevenueStats` , `payments.getStarsRevenueWithdrawalUrl` , `stories.searchPosts`

**Changed methods**

* `messages.saveDraft` : id `7ff3b806` → `d372c5ce` , added `effect:flags.7?long`
* `payments.getStarsTransactions` : id `673ac2f9` → `97938d5a` , added `ascending:flags.2?true` , added `limit:int`

**Added types** : `FoundStory` , `GeoPointAddress` , `StarsRevenueStatus` , `payments.StarsRevenueStats` , `payments.StarsRevenueWithdrawalUrl` , `stories.FoundStories`

## Layer 181

2024-05-30 , [telegramdesktop/tdesktop@885dcf0b](https://raw.githubusercontent.com/telegramdesktop/tdesktop/885dcf0b284d84971281922c8a51cd145f0b3aac/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 180

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 15 | 0 | 3 |
| Methods | 8 | 0 | 0 |
| Types | 5 | 0 |  |

**Added constructors** : `factCheck` , `inputInvoiceStars` , `inputStorePaymentStars` , `payments.paymentFormStars` , `payments.paymentReceiptStars` , `payments.starsStatus` , `starsTopupOption` , `starsTransaction` , `starsTransactionPeer` , `starsTransactionPeerAppStore` , `starsTransactionPeerFragment` , `starsTransactionPeerPlayMarket` , `starsTransactionPeerPremiumBot` , `starsTransactionPeerUnsupported` , `updateStarsBalance`

**Changed constructors**

* `inputMediaInvoice` : id `8eb5a6d5` → `405fef0d` , `provider` from `string` to `flags.3?string`
* `message` : id `bde09c2e` → `94345242` , added `factcheck:flags2.3?FactCheck`
* `messageEntityBlockquote` : id `020df5d0` → `f1ccaaac` , added `flags:#` , added `collapsed:flags.0?true`

**Added methods** : `messages.deleteFactCheck` , `messages.editFactCheck` , `messages.getFactCheck` , `payments.getStarsStatus` , `payments.getStarsTopupOptions` , `payments.getStarsTransactions` , `payments.refundStarsCharge` , `payments.sendStarsForm`

**Added types** : `FactCheck` , `StarsTopupOption` , `StarsTransaction` , `StarsTransactionPeer` , `payments.StarsStatus`

## Layer 180

2024-05-30 , [telegramdesktop/tdesktop@5bfbae3a](https://raw.githubusercontent.com/telegramdesktop/tdesktop/5bfbae3afc9c666823d0589911e24aec35281247/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 179

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 4 | 0 | 2 |
| Methods | 4 | 0 | 5 |
| Types | 2 | 0 |  |

**Added constructors** : `availableEffect` , `messages.availableEffects` , `messages.availableEffectsNotModified` , `updateBroadcastRevenueTransactions`

**Changed constructors**

* `auth.sentCodeTypeFirebaseSms` : id `e57b1432` → `13c90f17` , added `play_integrity_nonce:flags.2?bytes`
* `message` : id `2357bf25` → `bde09c2e` , added `effect:flags2.2?long`

**Added methods** : `channels.searchPosts` , `invokeWithApnsSecret` , `invokeWithGooglePlayIntegrity` , `messages.getAvailableEffects`

**Changed methods**

* `auth.requestFirebaseSms` : id `89464b50` → `8e39261e` , added `play_integrity_token:flags.2?string`
* `auth.resendCode` : id `3ef1a9bf` → `cae47523` , added `flags:#` , added `reason:flags.0?string`
* `messages.sendMedia` : id `7bd66041` → `7852834e` , added `effect:flags.18?long`
* `messages.sendMessage` : id `dff8042c` → `983f9745` , added `effect:flags.18?long`
* `messages.sendMultiMedia` : id `0c964709` → `37b74355` , added `effect:flags.18?long`

**Added types** : `AvailableEffect` , `messages.AvailableEffects`

## Layer 179

2024-05-01 , [telegramdesktop/tdesktop@bb6fd4bc](https://raw.githubusercontent.com/telegramdesktop/tdesktop/bb6fd4bc4dbe36f3988d0baf5a60a32893d874f1/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 178

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 5 | 0 | 3 |
| Methods | 2 | 0 | 0 |
| Types | 1 | 0 |  |

**Added constructors** : `auth.sentCodeTypeSmsPhrase` , `auth.sentCodeTypeSmsWord` , `broadcastRevenueBalances` , `emojiGroupGreeting` , `emojiGroupPremium`

**Changed constructors**

* `poll` : id `86e18161` → `58747131` , `question` from `string` to `TextWithEntities`
* `pollAnswer` : id `6ca9c2e9` → `ff16e2ca` , `text` from `string` to `TextWithEntities`
* `stats.broadcastRevenueStats` : id `d07b4bad` → `5407e297` , added `balances:BroadcastRevenueBalances` , removed `current_balance:long` , removed `available_balance:long` , removed `overall_revenue:long`

**Added methods** : `auth.reportMissingCode` , `messages.getEmojiStickerGroups`

**Added types** : `BroadcastRevenueBalances`

## Layer 178

2024-04-23 , [telegramdesktop/tdesktop@ac15990b](https://raw.githubusercontent.com/telegramdesktop/tdesktop/ac15990b48831c27f45ad8e5583f028f01f6a232/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 177

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 5 | 1 | 6 |
| Methods | 4 | 0 | 3 |
| Types | 2 | 1 |  |

**Added constructors** : `reactionNotificationsFromAll` , `reactionNotificationsFromContacts` , `reactionsNotifySettings` , `updateNewStoryReaction` , `webPageAttributeStickerSet`

**Removed constructors** : `sponsoredWebPage`

**Changed constructors**

* `channelFull` : id `44c054a7` → `bbab348d` , added `reactions_limit:flags2.13?int`
* `chatFull` : id `c9d31138` → `2633421b` , added `reactions_limit:flags.20?int`
* `codeSettings` : added `unknown_number:flags.9?true`
* `sponsoredMessage` : id `ed5383f7` → `bdedf566` , added `url:string` , added `title:string` , added `photo:flags.6?Photo` , added `color:flags.13?PeerColor` , removed `show_peer_photo:flags.6?true` , removed `from_id:flags.3?Peer` , removed `chat_invite:flags.4?ChatInvite` , removed `chat_invite_hash:flags.4?string` , removed `channel_post:flags.2?int` , removed `start_param:flags.0?string` , removed `webpage:flags.9?SponsoredWebPage` , removed `app:flags.10?BotApp` , `button_text` from `flags.11?string` to `string`
* `stories.stories` : id `5dd8c3c8` → `63c3dd0a` , added `flags:#` , added `pinned_to_top:flags.0?Vector<int>`
* `userFull` : added `sponsored_enabled:flags2.7?true`

**Added methods** : `account.getReactionsNotifySettings` , `account.setReactionsNotifySettings` , `account.toggleSponsoredMessages` , `stories.togglePinnedToTop`

**Changed methods**

* `channels.getChannelRecommendations` : id `83b70d97` → `25a71742` , added `flags:#` , `channel` from `InputChannel` to `flags.0?InputChannel`
* `messages.searchGlobal` : added `broadcasts_only:flags.1?true`
* `messages.setChatAvailableReactions` : id `feb16771` → `5a150bd4` , added `flags:#` , added `reactions_limit:flags.0?int`

**Added types** : `ReactionNotificationsFrom` , `ReactionsNotifySettings`

**Removed types** : `SponsoredWebPage`

## Layer 177

2024-04-01 , [telegramdesktop/tdesktop@05a5e623](https://raw.githubusercontent.com/telegramdesktop/tdesktop/05a5e623272478ed792cb9cf73f99412339b712a/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 176

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 41 | 1 | 9 |
| Methods | 21 | 0 | 8 |
| Types | 24 | 0 |  |

**Added constructors** : `account.businessChatLinks` , `account.resolvedBusinessChatLinks` , `birthday` , `botBusinessConnection` , `broadcastRevenueTransactionProceeds` , `broadcastRevenueTransactionRefund` , `broadcastRevenueTransactionWithdrawal` , `businessBotRecipients` , `businessChatLink` , `businessIntro` , `channels.sponsoredMessageReportResultAdsHidden` , `channels.sponsoredMessageReportResultChooseOption` , `channels.sponsoredMessageReportResultReported` , `contactBirthday` , `contacts.contactBirthdays` , `fragment.collectibleInfo` , `inputBusinessBotRecipients` , `inputBusinessChatLink` , `inputBusinessIntro` , `inputCollectiblePhone` , `inputCollectibleUsername` , `inputKeyboardButtonRequestPeer` , `inputPrivacyKeyBirthday` , `inputPrivacyValueAllowPremium` , `messageActionRequestedPeerSentMe` , `messages.invitedUsers` , `messages.myStickers` , `missingInvitee` , `privacyKeyBirthday` , `privacyValueAllowPremium` , `requestedPeerChannel` , `requestedPeerChat` , `requestedPeerUser` , `sponsoredMessageReportOption` , `stats.broadcastRevenueStats` , `stats.broadcastRevenueTransactions` , `stats.broadcastRevenueWithdrawalUrl` , `updateBotBusinessConnect` , `updateBotDeleteBusinessMessage` , `updateBotEditBusinessMessage` , `updateBotNewBusinessMessage`

**Removed constructors** : `updateGroupInvitePrivacyForbidden`

**Changed constructors**

* `channelFull` : added `restricted_sponsored:flags2.11?true` , added `can_view_revenue:flags2.12?true`
* `connectedBot` : id `e7e999e7` → `bd068601` , `recipients` from `BusinessRecipients` to `BusinessBotRecipients`
* `message` : id `a66c7efc` → `2357bf25` , added `flags2:#` , added `offline:flags2.1?true` , added `via_business_bot_id:flags2.0?long`
* `peerSettings` : id `a518110d` → `acd66c5e` , added `business_bot_paused:flags.11?true` , added `business_bot_can_reply:flags.12?true` , added `business_bot_id:flags.13?long` , added `business_bot_manage_url:flags.13?string`
* `phoneCall` : id `967f7c67` → `30535af5` , added `custom_parameters:flags.7?DataJSON`
* `sponsoredMessage` : added `can_report:flags.12?true`
* `stickerSet` : added `creator:flags.11?true` , removed `animated:flags.5?true` , removed `videos:flags.6?true`
* `user` : added `bot_business:flags2.11?true`
* `userFull` : id `22ff3e85` → `cc997720` , added `business_intro:flags2.4?BusinessIntro` , added `birthday:flags2.5?Birthday` , added `personal_channel_id:flags2.6?long` , added `personal_channel_message:flags2.6?int`

**Added methods** : `account.createBusinessChatLink` , `account.deleteBusinessChatLink` , `account.disablePeerConnectedBot` , `account.editBusinessChatLink` , `account.getBotBusinessConnection` , `account.getBusinessChatLinks` , `account.resolveBusinessChatLink` , `account.toggleConnectedBotPaused` , `account.updateBirthday` , `account.updateBusinessIntro` , `account.updatePersonalChannel` , `channels.reportSponsoredMessage` , `channels.restrictSponsoredMessages` , `contacts.getBirthdays` , `fragment.getCollectibleInfo` , `invokeWithBusinessConnection` , `messages.getMyStickers` , `stats.getBroadcastRevenueStats` , `stats.getBroadcastRevenueTransactions` , `stats.getBroadcastRevenueWithdrawalUrl` , `stickers.replaceSticker`

**Changed methods**

* `account.updateConnectedBot` : id `9c2d527d` → `43d8521d` , `recipients` from `InputBusinessRecipients` to `InputBusinessBotRecipients`
* `channels.getAdminedPublicChannels` : added `for_personal:flags.2?true`
* `channels.inviteToChannel` : id `199f3a6c` → `c9e33d54` , result from `Updates` to `messages.InvitedUsers`
* `messages.addChatUser` : id `f24753e3` → `cbc6d107` , result from `Updates` to `messages.InvitedUsers`
* `messages.createChat` : id `0034a818` → `92ceddd4` , result from `Updates` to `messages.InvitedUsers`
* `messages.sendQuickReplyMessages` : id `33153ad4` → `6c750de1` , added `id:Vector<int>` , added `random_id:Vector<long>`
* `messages.uploadMedia` : id `519bc2b1` → `14967978` , added `flags:#` , added `business_connection_id:flags.0?string`
* `stickers.createStickerSet` : removed `animated:flags.1?true` , removed `videos:flags.4?true`

**Added types** : `Birthday` , `BotBusinessConnection` , `BroadcastRevenueTransaction` , `BusinessBotRecipients` , `BusinessChatLink` , `BusinessIntro` , `ContactBirthday` , `InputBusinessBotRecipients` , `InputBusinessChatLink` , `InputBusinessIntro` , `InputCollectible` , `MissingInvitee` , `RequestedPeer` , `SponsoredMessageReportOption` , `account.BusinessChatLinks` , `account.ResolvedBusinessChatLinks` , `channels.SponsoredMessageReportResult` , `contacts.ContactBirthdays` , `fragment.CollectibleInfo` , `messages.InvitedUsers` , `messages.MyStickers` , `stats.BroadcastRevenueStats` , `stats.BroadcastRevenueTransactions` , `stats.BroadcastRevenueWithdrawalUrl`

## Layer 176

2024-03-08 , [telegramdesktop/tdesktop@d5e920e4](https://raw.githubusercontent.com/telegramdesktop/tdesktop/d5e920e45ae1782e39e9ff4b9c15ba1c0acbfad9/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 175

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 28 | 0 | 4 |
| Methods | 16 | 0 | 7 |
| Types | 18 | 0 |  |

**Added constructors** : `account.connectedBots` , `businessAwayMessage` , `businessAwayMessageScheduleAlways` , `businessAwayMessageScheduleCustom` , `businessAwayMessageScheduleOutsideWorkHours` , `businessGreetingMessage` , `businessLocation` , `businessRecipients` , `businessWeeklyOpen` , `businessWorkHours` , `connectedBot` , `help.timezonesList` , `help.timezonesListNotModified` , `inputBusinessAwayMessage` , `inputBusinessGreetingMessage` , `inputBusinessRecipients` , `inputQuickReplyShortcut` , `inputQuickReplyShortcutId` , `messages.dialogFilters` , `messages.quickReplies` , `messages.quickRepliesNotModified` , `quickReply` , `timezone` , `updateDeleteQuickReply` , `updateDeleteQuickReplyMessages` , `updateNewQuickReply` , `updateQuickReplies` , `updateQuickReplyMessage`

**Changed constructors**

* `dialogFilter` : id `7438f7e8` → `5fb5523b` , added `color:flags.27?int`
* `dialogFilterChatlist` : id `d64a04a8` → `9fe28ea4` , added `color:flags.27?int`
* `message` : id `1e4c8a69` → `a66c7efc` , added `quick_reply_shortcut_id:flags.30?int`
* `userFull` : id `b9b12c6c` → `22ff3e85` , added `flags2:#` , added `business_work_hours:flags2.0?BusinessWorkHours` , added `business_location:flags2.1?BusinessLocation` , added `business_greeting_message:flags2.2?BusinessGreetingMessage` , added `business_away_message:flags2.3?BusinessAwayMessage`

**Added methods** : `account.getConnectedBots` , `account.updateBusinessAwayMessage` , `account.updateBusinessGreetingMessage` , `account.updateBusinessLocation` , `account.updateBusinessWorkHours` , `account.updateConnectedBot` , `help.getTimezonesList` , `messages.checkQuickReplyShortcut` , `messages.deleteQuickReplyMessages` , `messages.deleteQuickReplyShortcut` , `messages.editQuickReplyShortcut` , `messages.getQuickReplies` , `messages.getQuickReplyMessages` , `messages.reorderQuickReplies` , `messages.sendQuickReplyMessages` , `messages.toggleDialogFilterTags`

**Changed methods**

* `messages.editMessage` : id `48f71778` → `dfd14005` , added `quick_reply_shortcut_id:flags.17?int`
* `messages.forwardMessages` : id `c661bbc4` → `d5039208` , added `quick_reply_shortcut:flags.17?InputQuickReplyShortcut`
* `messages.getDialogFilters` : id `f19ed96d` → `efd48c89` , result from `Vector<DialogFilter>` to `messages.DialogFilters`
* `messages.sendInlineBotResult` : id `f7bc68ba` → `3ebee86a` , added `quick_reply_shortcut:flags.17?InputQuickReplyShortcut`
* `messages.sendMedia` : id `72ccc23d` → `7bd66041` , added `quick_reply_shortcut:flags.17?InputQuickReplyShortcut`
* `messages.sendMessage` : id `280d096f` → `dff8042c` , added `quick_reply_shortcut:flags.17?InputQuickReplyShortcut`
* `messages.sendMultiMedia` : id `456e8987` → `0c964709` , added `quick_reply_shortcut:flags.17?InputQuickReplyShortcut`

**Added types** : `BusinessAwayMessage` , `BusinessAwayMessageSchedule` , `BusinessGreetingMessage` , `BusinessLocation` , `BusinessRecipients` , `BusinessWeeklyOpen` , `BusinessWorkHours` , `ConnectedBot` , `InputBusinessAwayMessage` , `InputBusinessGreetingMessage` , `InputBusinessRecipients` , `InputQuickReplyShortcut` , `QuickReply` , `Timezone` , `account.ConnectedBots` , `help.TimezonesList` , `messages.DialogFilters` , `messages.QuickReplies`

## Layer 175

2024-03-08 , [telegramdesktop/tdesktop@0c991466](https://raw.githubusercontent.com/telegramdesktop/tdesktop/0c991466f5b1918178d0d878af6b86050b997b7b/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 174

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 4 | 0 | 0 |
| Methods | 7 | 0 | 0 |
| Types | 3 | 0 |  |

**Added constructors** : `smsJob` , `smsjobs.eligibleToJoin` , `smsjobs.status` , `updateSmsJob`

**Added methods** : `smsjobs.finishJob` , `smsjobs.getSmsJob` , `smsjobs.getStatus` , `smsjobs.isEligibleToJoin` , `smsjobs.join` , `smsjobs.leave` , `smsjobs.updateSettings`

**Added types** : `SmsJob` , `smsjobs.EligibilityToJoin` , `smsjobs.Status`

## Layer 174

2024-02-15 , [telegramdesktop/tdesktop@11f08472](https://raw.githubusercontent.com/telegramdesktop/tdesktop/11f084729556cad68bc4949df2740409b41fb03b/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 173

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 2 | 0 | 6 |
| Methods | 2 | 0 | 0 |
| Types | 0 | 0 |  |

**Added constructors** : `channelAdminLogEventActionChangeEmojiStickerSet` , `messageActionBoostApply`

**Changed constructors**

* `channelFull` : id `0f2bcb6f` → `44c054a7` , added `boosts_applied:flags2.8?int` , added `boosts_unrestrict:flags2.9?int` , added `emojiset:flags2.10?StickerSet`
* `help.peerColorOption` : id `ef8430ab` → `adec6ebe` , added `group_min_level:flags.4?int`
* `inputReplyToStory` : id `15b0f283` → `5881323a` , added `peer:InputPeer` , removed `user_id:InputUser`
* `message` : id `76bec211` → `1e4c8a69` , added `from_boosts_applied:flags.29?int`
* `messageReplyStoryHeader` : id `9c98bfc1` → `0e5af939` , added `peer:Peer` , removed `user_id:long`
* `storyItem` : id `af6365a1` → `79b26a24` , added `from_id:flags.18?Peer`

**Added methods** : `channels.setBoostsToUnblockRestrictions` , `channels.setEmojiStickers`

## Layer 173

2024-02-01 , [telegramdesktop/tdesktop@c06699e8](https://raw.githubusercontent.com/telegramdesktop/tdesktop/c06699e8e76e45f8d8bb4ee8b2114391e3852688/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 172

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 0 | 0 |
| Methods | 0 | 0 | 2 |
| Types | 0 | 0 |  |

**Changed methods**

* `auth.signUp` : id `80eee427` → `aac7b717` , added `flags:#` , added `no_joined_notifications:flags.0?true`
* `messages.getSavedReactionTags` : id `761ddacf` → `3637e05b` , added `flags:#` , added `peer:flags.0?InputPeer`

## Layer 172

2024-01-17 , [telegramdesktop/tdesktop@6e319937](https://raw.githubusercontent.com/telegramdesktop/tdesktop/6e31993777f61b795a09beea5041c6aa007e92a6/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 171

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 0 | 6 |
| Methods | 2 | 0 | 0 |
| Types | 1 | 0 |  |

**Added constructors** : `outboxReadDate`

**Changed constructors**

* `globalPrivacySettings` : added `hide_read_marks:flags.3?true` , added `new_noncontact_peers_require_premium:flags.4?true`
* `user` : added `contact_require_premium:flags2.10?true`
* `userFull` : added `contact_require_premium:flags.29?true` , added `read_dates_private:flags.30?true`
* `userStatusLastMonth` : id `77ebc742` → `65899777` , added `flags:#` , added `by_me:flags.0?true`
* `userStatusLastWeek` : id `07bf09fc` → `541a1d1a` , added `flags:#` , added `by_me:flags.0?true`
* `userStatusRecently` : id `e26f42f1` → `7b197dc8` , added `flags:#` , added `by_me:flags.0?true`

**Added methods** : `messages.getOutboxReadDate` , `users.getIsPremiumRequiredToContact`

**Added types** : `OutboxReadDate`

## Layer 171

2024-01-16 , [telegramdesktop/tdesktop@0faf801d](https://raw.githubusercontent.com/telegramdesktop/tdesktop/0faf801de7853ff7a3270e6e4bf3ce23c255d6b7/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 170

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 4 | 0 | 1 |
| Methods | 3 | 0 | 1 |
| Types | 2 | 0 |  |

**Added constructors** : `messages.savedReactionTags` , `messages.savedReactionTagsNotModified` , `savedReactionTag` , `updateSavedReactionTags`

**Changed constructors**

* `messageReactions` : added `reactions_as_tags:flags.3?true`

**Added methods** : `messages.getDefaultTagReactions` , `messages.getSavedReactionTags` , `messages.updateSavedReactionTag`

**Changed methods**

* `messages.search` : id `a7b4e929` → `29ee847a` , added `saved_reaction:flags.3?Vector<Reaction>`

**Added types** : `SavedReactionTag` , `messages.SavedReactionTags`

## Layer 170

2023-12-31 , [telegramdesktop/tdesktop@878b4bb5](https://raw.githubusercontent.com/telegramdesktop/tdesktop/878b4bb5af78d9028a9f809f99aad94dcf3ab2af/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 169

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 6 | 0 | 3 |
| Methods | 6 | 0 | 4 |
| Types | 2 | 0 |  |

**Added constructors** : `messages.savedDialogs` , `messages.savedDialogsNotModified` , `messages.savedDialogsSlice` , `savedDialog` , `updatePinnedSavedDialogs` , `updateSavedDialogPinned`

**Changed constructors**

* `message` : id `38116ee0` → `76bec211` , added `saved_peer_id:flags.28?Peer`
* `messageFwdHeader` : id `5f777dce` → `4e4df4bb` , added `saved_out:flags.11?true` , added `saved_from_id:flags.8?Peer` , added `saved_from_name:flags.9?string` , added `saved_date:flags.10?int`
* `messageMediaDocument` : added `video:flags.6?true` , added `round:flags.7?true` , added `voice:flags.8?true`

**Added methods** : `messages.deleteSavedHistory` , `messages.getPinnedSavedDialogs` , `messages.getSavedDialogs` , `messages.getSavedHistory` , `messages.reorderPinnedSavedDialogs` , `messages.toggleSavedDialogPin`

**Changed methods**

* `messages.getSearchCounters` : id `00ae7cc1` → `1bbcf300` , added `saved_peer_id:flags.2?InputPeer`
* `messages.getSearchResultsCalendar` : id `49f0bde9` → `6aa3f6bd` , added `flags:#` , added `saved_peer_id:flags.2?InputPeer`
* `messages.getSearchResultsPositions` : id `6e9583a3` → `9c7f2f10` , added `flags:#` , added `saved_peer_id:flags.2?InputPeer`
* `messages.search` : id `a0fda762` → `a7b4e929` , added `saved_peer_id:flags.2?InputPeer`

**Added types** : `SavedDialog` , `messages.SavedDialogs`

## Layer 169

2023-12-22 , [telegramdesktop/tdesktop@41ae1f56](https://raw.githubusercontent.com/telegramdesktop/tdesktop/41ae1f56ed7741d020c6e07d39e996bd54f776ed/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 168

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 0 | 2 |
| Methods | 1 | 0 | 1 |
| Types | 0 | 0 |  |

**Added constructors** : `inputStickerSetEmojiChannelDefaultStatuses`

**Changed constructors**

* `keyboardButtonRequestPeer` : id `0d0b468c` → `53d7bfd8` , added `max_quantity:int`
* `messageActionRequestedPeer` : id `fe77345d` → `31518e9b` , added `peers:Vector<Peer>` , removed `peer:Peer`

**Added methods** : `account.getChannelDefaultEmojiStatuses`

**Changed methods**

* `messages.sendBotRequestedPeer` : id `fe38d01b` → `91b2d060` , added `requested_peers:Vector<InputPeer>` , removed `requested_peer:InputPeer`

## Layer 168

2023-12-16 , [telegramdesktop/tdesktop@60e72768](https://raw.githubusercontent.com/telegramdesktop/tdesktop/60e72768e19a85c3ba535fb2ed09f15b9b5c9127/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 167

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 15 | 2 | 10 |
| Methods | 3 | 1 | 3 |
| Types | 2 | 0 |  |

**Added constructors** : `channelAdminLogEventActionChangeEmojiStatus` , `channelAdminLogEventActionChangePeerColor` , `channelAdminLogEventActionChangeProfilePeerColor` , `channelAdminLogEventActionChangeWallpaper` , `inputMediaAreaChannelPost` , `mediaAreaChannelPost` , `messageMediaGiveawayResults` , `stories.storyReactionsList` , `storyReaction` , `storyReactionPublicForward` , `storyReactionPublicRepost` , `storyViewPublicForward` , `storyViewPublicRepost` , `updateBotMessageReaction` , `updateBotMessageReactions`

**Removed constructors** : `channelAdminLogEventActionChangeBackgroundEmoji` , `channelAdminLogEventActionChangeColor`

**Changed constructors**

* `channel` : id `8e87ccd8` → `0aadfc8f` , added `profile_color:flags2.8?PeerColor` , added `emoji_status:flags2.9?EmojiStatus` , added `level:flags2.10?int`
* `channelFull` : id `723027bd` → `0f2bcb6f` , added `wallpaper:flags2.7?WallPaper`
* `help.peerColorOption` : id `135bd42f` → `ef8430ab` , added `channel_min_level:flags.3?int`
* `inputStorePaymentPremiumGiveaway` : id `7c9375e6` → `160544ca` , added `winners_are_visible:flags.3?true` , added `prize_description:flags.4?string`
* `messageActionGiftCode` : id `d2cfdb0e` → `678c2e09` , added `currency:flags.2?string` , added `amount:flags.2?long` , added `crypto_currency:flags.3?string` , added `crypto_amount:flags.3?long`
* `messageMediaGiveaway` : id `58260664` → `daad85b0` , added `winners_are_visible:flags.2?true` , added `prize_description:flags.3?string`
* `payments.checkedGiftCode` : id `b722f158` → `284a1096` , `from_id` from `Peer` to `flags.4?Peer`
* `stickerSet` : added `channel_emoji_status:flags.10?true`
* `stories.storyViewsList` : id `46e9b9ec` → `59d78fc5` , added `views_count:int` , added `forwards_count:int` , added `chats:Vector<Chat>`
* `wallPaperSettings` : id `1dc1bca4` → `372efcd0` , added `emoticon:flags.7?string`

**Added methods** : `account.getChannelRestrictedStatusEmojis` , `channels.updateEmojiStatus` , `stories.getStoryReactionsList`

**Removed methods** : `help.getAppChangelog`

**Changed methods**

* `channels.updateColor` : id `621a201f` → `d8aa3671` , added `for_profile:flags.1?true` , `color` from `int` to `flags.2?int`
* `stats.getMessagePublicForwards` : id `5630281b` → `5f150144` , added `offset:string` , removed `offset_rate:int` , removed `offset_peer:InputPeer` , removed `offset_id:int` , result from `messages.Messages` to `stats.PublicForwards`
* `stories.getStoryViewsList` : added `forwards_first:flags.3?true`

**Added types** : `StoryReaction` , `stories.StoryReactionsList`

## Layer 167

2023-11-28 , [telegramdesktop/tdesktop@23a04131](https://raw.githubusercontent.com/telegramdesktop/tdesktop/23a0413113ad582bc3ee762aa1265e2bae363c29/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 166

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 17 | 2 | 13 |
| Methods | 8 | 0 | 3 |
| Types | 9 | 1 |  |

**Added constructors** : `help.peerColorOption` , `help.peerColorProfileSet` , `help.peerColorSet` , `help.peerColors` , `help.peerColorsNotModified` , `messageActionGiveawayResults` , `peerColor` , `postInteractionCountersMessage` , `postInteractionCountersStory` , `publicForwardMessage` , `publicForwardStory` , `stats.publicForwards` , `stats.storyStats` , `storyFwdHeader` , `updateBotChatBoost` , `updateChannelViewForumAsMessages` , `updatePeerWallpaper`

**Removed constructors** : `messageActionSetSameChatWallPaper` , `messageInteractionCounters`

**Changed constructors**

* `channel` : id `1981ea7e` → `8e87ccd8` , removed `background_emoji_id:flags2.5?long` , `color` from `flags2.6?int` to `flags2.7?PeerColor`
* `channelFull` : added `view_forum_as_messages:flags2.6?true`
* `dialog` : added `view_forum_as_messages:flags.6?true`
* `inputReplyToMessage` : id `073ec805` → `22c0f6d5` , added `quote_offset:flags.4?int`
* `messageActionSetChatWallPaper` : id `bc44a927` → `5060a3f4` , added `flags:#` , added `same:flags.0?true` , added `for_both:flags.1?true`
* `messageReplyHeader` : id `6eebcabd` → `afbc09db` , added `quote_offset:flags.10?int`
* `messages.transcribedAudio` : id `93752c52` → `cfb9d957` , added `trial_remains_num:flags.1?int` , added `trial_remains_until_date:flags.1?int`
* `sponsoredMessage` : id `daafff6b` → `ed5383f7` , added `app:flags.10?BotApp` , added `button_text:flags.11?string`
* `stats.broadcastStats` : id `bdf78394` → `396ca5fc` , added `reactions_per_post:StatsAbsValueAndPrev` , added `views_per_story:StatsAbsValueAndPrev` , added `shares_per_story:StatsAbsValueAndPrev` , added `reactions_per_story:StatsAbsValueAndPrev` , added `reactions_by_emotion_graph:StatsGraph` , added `story_interactions_graph:StatsGraph` , added `story_reactions_by_emotion_graph:StatsGraph` , added `recent_posts_interactions:Vector<PostInteractionCounters>` , removed `recent_message_interactions:Vector<MessageInteractionCounters>`
* `stats.messageStats` : id `8999f295` → `7fe91c14` , added `reactions_by_emotion_graph:StatsGraph`
* `storyItem` : id `44c457ce` → `af6365a1` , added `fwd_from:flags.17?StoryFwdHeader`
* `user` : id `eb602f25` → `215c4438` , added `profile_color:flags2.9?PeerColor` , removed `background_emoji_id:flags2.6?long` , `color` from `flags2.7?int` to `flags2.8?PeerColor`
* `userFull` : added `wallpaper_overridden:flags.28?true`

**Added methods** : `channels.getChannelRecommendations` , `channels.toggleViewForumAsMessages` , `help.getPeerColors` , `help.getPeerProfileColors` , `messages.searchEmojiStickerSets` , `premium.getUserBoosts` , `stats.getStoryPublicForwards` , `stats.getStoryStats`

**Changed methods**

* `account.updateColor` : id `a001cc43` → `7cefa15d` , added `for_profile:flags.1?true` , `color` from `int` to `flags.2?int`
* `messages.setChatWallPaper` : added `for_both:flags.3?true` , added `revert:flags.4?true`
* `stories.sendStory` : id `bcb73644` → `e4e6694b` , added `fwd_modified:flags.7?true` , added `fwd_from_id:flags.6?InputPeer` , added `fwd_from_story:flags.6?int`

**Added types** : `PeerColor` , `PostInteractionCounters` , `PublicForward` , `StoryFwdHeader` , `help.PeerColorOption` , `help.PeerColorSet` , `help.PeerColors` , `stats.PublicForwards` , `stats.StoryStats`

**Removed types** : `MessageInteractionCounters`

## Layer 166

2023-10-26 , [telegramdesktop/tdesktop@cc8408d1](https://raw.githubusercontent.com/telegramdesktop/tdesktop/cc8408d11c0de9e252476d88a444936786a1729b/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 165

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 21 | 5 | 17 |
| Methods | 12 | 4 | 6 |
| Types | 9 | 4 |  |

**Added constructors** : `boost` , `botInlineMessageMediaWebPage` , `channelAdminLogEventActionChangeBackgroundEmoji` , `channelAdminLogEventActionChangeColor` , `inputBotInlineMessageMediaWebPage` , `inputInvoicePremiumGiftCode` , `inputMediaWebPage` , `inputStorePaymentPremiumGiftCode` , `inputStorePaymentPremiumGiveaway` , `messageActionGiftCode` , `messageActionGiveawayLaunch` , `messageMediaGiveaway` , `myBoost` , `payments.checkedGiftCode` , `payments.giveawayInfo` , `payments.giveawayInfoResults` , `premium.boostsList` , `premium.boostsStatus` , `premium.myBoosts` , `premiumGiftCodeOption` , `prepaidGiveaway`

**Removed constructors** : `booster` , `stories.boostersList` , `stories.boostsStatus` , `stories.canApplyBoostOk` , `stories.canApplyBoostReplace`

**Changed constructors**

* `botInlineMessageMediaAuto` : added `invert_media:flags.3?true`
* `botInlineMessageText` : added `invert_media:flags.3?true`
* `channel` : id `94f592db` → `1981ea7e` , added `color:flags2.6?int` , added `background_emoji_id:flags2.5?long`
* `chatInvite` : id `300c44c1` → `cde0ec40` , added `color:int`
* `draftMessage` : id `fd8e711f` → `3fccf7ef` , added `invert_media:flags.6?true` , added `reply_to:flags.4?InputReplyTo` , added `media:flags.5?InputMedia` , removed `reply_to_msg_id:flags.0?int`
* `inputBotInlineMessageMediaAuto` : added `invert_media:flags.3?true`
* `inputBotInlineMessageText` : added `invert_media:flags.3?true`
* `inputReplyToMessage` : id `9c5386e4` → `073ec805` , added `reply_to_peer_id:flags.1?InputPeer` , added `quote_text:flags.2?string` , added `quote_entities:flags.3?Vector<MessageEntity>`
* `message` : added `invert_media:flags.27?true`
* `messageMediaWebPage` : id `a32dd600` → `ddf10c3b` , added `flags:#` , added `force_large_media:flags.0?true` , added `force_small_media:flags.1?true` , added `manual:flags.3?true` , added `safe:flags.4?true`
* `messageReplyHeader` : id `a6d57763` → `6eebcabd` , added `quote:flags.9?true` , added `reply_from:flags.5?MessageFwdHeader` , added `reply_media:flags.8?MessageMedia` , added `quote_text:flags.6?string` , added `quote_entities:flags.7?Vector<MessageEntity>` , `reply_to_msg_id` from `int` to `flags.4?int`
* `stickerSet` : added `text_color:flags.9?true`
* `updateServiceNotification` : added `invert_media:flags.2?true`
* `user` : id `abb5f120` → `eb602f25` , added `color:flags2.7?int` , added `background_emoji_id:flags2.6?long`
* `webPage` : added `has_large_media:flags.13?true`
* `webPageEmpty` : id `eb1477e8` → `211a1788` , added `flags:#` , added `url:flags.0?string`
* `webPagePending` : id `c586da1c` → `b0d13e47` , added `flags:#` , added `url:flags.0?string`

**Added methods** : `account.getDefaultBackgroundEmojis` , `account.updateColor` , `channels.updateColor` , `payments.applyGiftCode` , `payments.checkGiftCode` , `payments.getGiveawayInfo` , `payments.getPremiumGiftCodeOptions` , `payments.launchPrepaidGiveaway` , `premium.applyBoost` , `premium.getBoostsList` , `premium.getBoostsStatus` , `premium.getMyBoosts`

**Removed methods** : `stories.applyBoost` , `stories.canApplyBoost` , `stories.getBoostersList` , `stories.getBoostsStatus`

**Changed methods**

* `messages.editInlineBotMessage` : added `invert_media:flags.16?true`
* `messages.editMessage` : added `invert_media:flags.16?true`
* `messages.saveDraft` : id `b4331e3f` → `7ff3b806` , added `invert_media:flags.6?true` , added `reply_to:flags.4?InputReplyTo` , added `media:flags.5?InputMedia` , removed `reply_to_msg_id:flags.0?int` , removed `top_msg_id:flags.2?int`
* `messages.sendMedia` : added `invert_media:flags.16?true`
* `messages.sendMessage` : added `invert_media:flags.16?true`
* `messages.sendMultiMedia` : added `invert_media:flags.16?true`

**Added types** : `Boost` , `MyBoost` , `PremiumGiftCodeOption` , `PrepaidGiveaway` , `payments.CheckedGiftCode` , `payments.GiveawayInfo` , `premium.BoostsList` , `premium.BoostsStatus` , `premium.MyBoosts`

**Removed types** : `Booster` , `stories.BoostersList` , `stories.BoostsStatus` , `stories.CanApplyBoostResult`

## Layer 165

2023-09-28 , [telegramdesktop/tdesktop@4cb5bea6](https://raw.githubusercontent.com/telegramdesktop/tdesktop/4cb5bea69b5b917fae99126308761415d1f57762/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 164

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 0 | 1 |
| Methods | 0 | 0 | 1 |
| Types | 1 | 0 |  |

**Added constructors** : `messages.webPage`

**Changed constructors**

* `stories.boostsStatus` : id `66ea1fef` → `e5c1aa5c` , added `boost_url:string`

**Changed methods**

* `messages.getWebPage` : id `32ca8f91` → `8d9692a3` , result from `WebPage` to `messages.WebPage`

**Added types** : `messages.WebPage`

## Layer 164

2023-09-22 , [telegramdesktop/tdesktop@d5b429e9](https://raw.githubusercontent.com/telegramdesktop/tdesktop/d5b429e910a14592f566b01b7fc2d587e72de12a/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 163

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 8 | 2 | 15 |
| Methods | 9 | 4 | 15 |
| Types | 6 | 2 |  |

**Added constructors** : `booster` , `mediaAreaSuggestedReaction` , `peerStories` , `stories.boostersList` , `stories.boostsStatus` , `stories.canApplyBoostOk` , `stories.canApplyBoostReplace` , `stories.peerStories`

**Removed constructors** : `stories.userStories` , `userStories`

**Changed constructors**

* `channel` : id `83259464` → `94f592db` , added `stories_hidden:flags2.1?true` , added `stories_hidden_min:flags2.2?true` , added `stories_unavailable:flags2.3?true` , added `stories_max_id:flags2.4?int`
* `channelFull` : id `f2355507` → `723027bd` , added `stories_pinned_available:flags2.5?true` , added `stories:flags2.4?PeerStories`
* `chatAdminRights` : added `post_stories:flags.14?true` , added `edit_stories:flags.15?true` , added `delete_stories:flags.16?true`
* `inputMediaStory` : id `9a86b58f` → `89fdd778` , added `peer:InputPeer` , removed `user_id:InputUser`
* `invoice` : id `3e85a91b` → `5db95a15` , added `terms_url:flags.10?string` , removed `recurring_terms_url:flags.9?string`
* `messageMediaStory` : id `cbb20d88` → `68cb6283` , added `peer:Peer` , removed `user_id:long`
* `stories.allStories` : id `519d899e` → `6efc5e81` , added `peer_stories:Vector<PeerStories>` , added `chats:Vector<Chat>` , removed `user_stories:Vector<UserStories>`
* `stories.stories` : id `4fe57df1` → `5dd8c3c8` , added `chats:Vector<Chat>`
* `storyItem` : added `out:flags.16?true`
* `storyViews` : id `c64c0b97` → `8d595cd6` , added `forwards_count:flags.2?int` , added `reactions:flags.3?Vector<ReactionCount>` , `reactions_count` from `int` to `flags.4?int`
* `updateReadStories` : id `feb5345a` → `f74e932b` , added `peer:Peer` , removed `user_id:long`
* `updateSentStoryReaction` : id `e3a73d20` → `7d627683` , added `peer:Peer` , removed `user_id:long`
* `updateStory` : id `205a4133` → `75b3b798` , added `peer:Peer` , removed `user_id:long`
* `userFull` : id `4fe1cc86` → `b9b12c6c` , `stories` from `flags.25?UserStories` to `flags.25?PeerStories`
* `webPageAttributeStory` : id `939a4671` → `2e94c3e7` , added `peer:Peer` , removed `user_id:long`

**Added methods** : `stories.applyBoost` , `stories.canApplyBoost` , `stories.getAllReadPeerStories` , `stories.getBoostersList` , `stories.getBoostsStatus` , `stories.getChatsToSend` , `stories.getPeerMaxIDs` , `stories.getPeerStories` , `stories.togglePeerStoriesHidden`

**Removed methods** : `contacts.toggleStoriesHidden` , `stories.getAllReadUserStories` , `stories.getUserStories` , `users.getStoriesMaxIDs`

**Changed methods**

* `stories.canSendStory` : id `b100d45d` → `c7dfdfdd` , added `peer:InputPeer`
* `stories.deleteStories` : id `b5d501d7` → `ae59db5f` , added `peer:InputPeer`
* `stories.editStory` : id `a9b91ae4` → `b583ba46` , added `peer:InputPeer`
* `stories.exportStoryLink` : id `16e443ce` → `7b8def20` , added `peer:InputPeer` , removed `user_id:InputUser`
* `stories.getPinnedStories` : id `0b471137` → `5821a5dc` , added `peer:InputPeer` , removed `user_id:InputUser`
* `stories.getStoriesArchive` : id `1f5bc5d2` → `b4352016` , added `peer:InputPeer`
* `stories.getStoriesByID` : id `6a15cf46` → `5774ca74` , added `peer:InputPeer` , removed `user_id:InputUser`
* `stories.getStoriesViews` : id `9a75d6a6` → `28e16cc8` , added `peer:InputPeer`
* `stories.getStoryViewsList` : id `f95f61a4` → `7ed23c57` , added `peer:InputPeer`
* `stories.incrementStoryViews` : id `22126127` → `b2028afb` , added `peer:InputPeer` , removed `user_id:InputUser`
* `stories.readStories` : id `edc5105b` → `a556dac8` , added `peer:InputPeer` , removed `user_id:InputUser`
* `stories.report` : id `c95be06a` → `1923fa8c` , added `peer:InputPeer` , removed `user_id:InputUser`
* `stories.sendReaction` : id `49aaa9b3` → `7fd736b2` , added `peer:InputPeer` , removed `user_id:InputUser`
* `stories.sendStory` : id `d455fcec` → `bcb73644` , added `peer:InputPeer`
* `stories.togglePinned` : id `51602944` → `9a75a1ef` , added `peer:InputPeer`

**Added types** : `Booster` , `PeerStories` , `stories.BoostersList` , `stories.BoostsStatus` , `stories.CanApplyBoostResult` , `stories.PeerStories`

**Removed types** : `UserStories` , `stories.UserStories`

## Layer 163

2023-09-12 , [telegramdesktop/tdesktop@73f31104](https://raw.githubusercontent.com/telegramdesktop/tdesktop/73f31104035084a95ff20e54fe772248df7de67c/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 162

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 0 | 4 |
| Methods | 0 | 0 | 2 |
| Types | 0 | 0 |  |

**Added constructors** : `updateNewAuthorization`

**Changed constructors**

* `attachMenuBot` : id `c8aa2cd2` → `d90d8dfe` , added `show_in_attach_menu:flags.3?true` , added `show_in_side_menu:flags.4?true` , added `side_menu_disclaimer_needed:flags.5?true` , `peer_types` from `Vector<AttachMenuPeerType>` to `flags.3?Vector<AttachMenuPeerType>`
* `authorization` : added `unconfirmed:flags.5?true`
* `messages.botApp` : added `has_settings:flags.2?true`
* `updateReadMessagesContents` : id `68c13933` → `f8227181` , added `flags:#` , added `date:flags.0?int`

**Changed methods**

* `account.changeAuthorizationSettings` : added `confirmed:flags.3?true`
* `messages.requestSimpleWebView` : id `299bec8e` → `1a46500a` , added `from_side_menu:flags.2?true` , added `start_param:flags.4?string` , `url` from `string` to `flags.3?string`

## Layer 162

2023-09-04 , [telegramdesktop/tdesktop@8255de1b](https://raw.githubusercontent.com/telegramdesktop/tdesktop/8255de1ba80ef9d25012e7446e014ed237169f11/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 161

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 0 | 3 |
| Methods | 4 | 0 | 0 |
| Types | 0 | 0 |  |

**Changed constructors**

* `chatInvite` : added `verified:flags.7?true` , added `scam:flags.8?true` , added `fake:flags.9?true`
* `messageActionBotAllowed` : added `from_request:flags.3?true`
* `storyViews` : added `has_viewers:flags.1?true`

**Added methods** : `bots.allowSendMessage` , `bots.canSendMessage` , `bots.invokeWebViewCustomMethod` , `stories.canSendStory`

## Layer 161

2023-08-14 , [telegramdesktop/tdesktop@dbe7f428](https://raw.githubusercontent.com/telegramdesktop/tdesktop/dbe7f4288135eeb384024277503a7e0a7fd5413a/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 160

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 7 | 0 | 8 |
| Methods | 3 | 0 | 6 |
| Types | 3 | 0 |  |

**Added constructors** : `inputMediaAreaVenue` , `mediaAreaCoordinates` , `mediaAreaGeoPoint` , `mediaAreaVenue` , `storiesStealthMode` , `updateSentStoryReaction` , `updateStoriesStealthMode`

**Changed constructors**

* `stories.allStories` : id `839e0428` → `519d899e` , added `stealth_mode:StoriesStealthMode`
* `stories.allStoriesNotModified` : id `47e0a07e` → `1158fe3e` , added `flags:#` , added `stealth_mode:StoriesStealthMode`
* `stories.storyViewsList` : id `fb3f77ac` → `46e9b9ec` , added `flags:#` , added `reactions_count:int` , added `next_offset:flags.0?string`
* `storyItem` : id `562aa637` → `44c457ce` , added `media_areas:flags.14?Vector<MediaArea>` , added `sent_reaction:flags.15?Reaction`
* `storyView` : id `a71aacc2` → `b0bdeac5` , added `flags:#` , added `blocked:flags.0?true` , added `blocked_my_stories_from:flags.1?true` , added `reaction:flags.2?Reaction`
* `storyViews` : id `d36760cf` → `c64c0b97` , added `reactions_count:int`
* `updatePeerBlocked` : id `246a4b22` → `ebe07752` , added `flags:#` , added `blocked_my_stories_from:flags.1?true` , `blocked` from `Bool` to `flags.0?true` , parameters reordered
* `userFull` : added `blocked_my_stories_from:flags.27?true`

**Added methods** : `contacts.setBlocked` , `stories.activateStealthMode` , `stories.sendReaction`

**Changed methods**

* `contacts.block` : id `68cc1411` → `2e2e8734` , added `flags:#` , added `my_stories_from:flags.0?true`
* `contacts.getBlocked` : id `f57c350f` → `9a868f80` , added `flags:#` , added `my_stories_from:flags.0?true`
* `contacts.unblock` : id `bea65d50` → `b550d328` , added `flags:#` , added `my_stories_from:flags.0?true`
* `stories.editStory` : id `2aae7a41` → `a9b91ae4` , added `media_areas:flags.3?Vector<MediaArea>`
* `stories.getStoryViewsList` : id `4b3b5e97` → `f95f61a4` , added `flags:#` , added `just_contacts:flags.0?true` , added `reactions_first:flags.2?true` , added `q:flags.1?string` , added `offset:string` , removed `offset_date:int` , removed `offset_id:long`
* `stories.sendStory` : id `424cd47a` → `d455fcec` , added `media_areas:flags.5?Vector<MediaArea>`

**Added types** : `MediaArea` , `MediaAreaCoordinates` , `StoriesStealthMode`

## Layer 160

2023-07-20 , [telegramdesktop/tdesktop@ffd691e5](https://raw.githubusercontent.com/telegramdesktop/tdesktop/ffd691e5565241b530c9a11f4e4649011184c49d/Telegram/SourceFiles/mtproto/scheme/api.tl) , compared with layer 159

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 24 | 0 | 8 |
| Methods | 20 | 0 | 8 |
| Types | 11 | 0 |  |

**Added constructors** : `exportedStoryLink` , `inputMediaStory` , `inputPrivacyValueAllowCloseFriends` , `inputReplyToMessage` , `inputReplyToStory` , `messageMediaStory` , `messageReplyStoryHeader` , `privacyValueAllowCloseFriends` , `stories.allStories` , `stories.allStoriesNotModified` , `stories.stories` , `stories.storyViews` , `stories.storyViewsList` , `stories.userStories` , `storyItem` , `storyItemDeleted` , `storyItemSkipped` , `storyView` , `storyViews` , `updateReadStories` , `updateStory` , `updateStoryID` , `userStories` , `webPageAttributeStory`

**Changed constructors**

* `autoDownloadSettings` : added `stories_preload:flags.4?true`
* `documentAttributeVideo` : id `0ef02ce6` → `d38ff1c2` , added `nosound:flags.3?true` , added `preload_prefix_size:flags.2?int` , `duration` from `int` to `double`
* `globalPrivacySettings` : id `bea2f424` → `734c4ccb` , added `keep_archived_unmuted:flags.1?true` , added `keep_archived_folders:flags.2?true` , `archive_and_mute_new_noncontact_peers` from `flags.0?Bool` to `flags.0?true`
* `inputPeerNotifySettings` : id `df1f002b` → `cacb6ae2` , added `stories_muted:flags.6?Bool` , added `stories_hide_sender:flags.7?Bool` , added `stories_sound:flags.8?NotificationSound`
* `messageMediaDocument` : id `9cb070d7` → `4cf4d72d` , added `alt_document:flags.5?Document`
* `peerNotifySettings` : id `a83b0426` → `99622c0c` , added `stories_muted:flags.6?Bool` , added `stories_hide_sender:flags.7?Bool` , added `stories_ios_sound:flags.8?NotificationSound` , added `stories_android_sound:flags.9?NotificationSound` , added `stories_other_sound:flags.10?NotificationSound`
* `user` : id `8f97c628` → `abb5f120` , added `close_friend:flags2.2?true` , added `stories_hidden:flags2.3?true` , added `stories_unavailable:flags2.4?true` , added `stories_max_id:flags2.5?int`
* `userFull` : id `93eadb53` → `4fe1cc86` , added `stories_pinned_available:flags.26?true` , added `stories:flags.25?UserStories`

**Added methods** : `contacts.editCloseFriends` , `contacts.toggleStoriesHidden` , `stories.deleteStories` , `stories.editStory` , `stories.exportStoryLink` , `stories.getAllReadUserStories` , `stories.getAllStories` , `stories.getPinnedStories` , `stories.getStoriesArchive` , `stories.getStoriesByID` , `stories.getStoriesViews` , `stories.getStoryViewsList` , `stories.getUserStories` , `stories.incrementStoryViews` , `stories.readStories` , `stories.report` , `stories.sendStory` , `stories.toggleAllStoriesHidden` , `stories.togglePinned` , `users.getStoriesMaxIDs`

**Changed methods**

* `account.getNotifyExceptions` : added `compare_stories:flags.2?true`
* `messages.prolongWebView` : id `7ff34309` → `b0d81a83` , added `reply_to:flags.0?InputReplyTo` , removed `reply_to_msg_id:flags.0?int` , removed `top_msg_id:flags.9?int`
* `messages.requestWebView` : id `178b480b` → `269dc2c1` , added `reply_to:flags.0?InputReplyTo` , removed `reply_to_msg_id:flags.0?int` , removed `top_msg_id:flags.9?int`
* `messages.sendInlineBotResult` : id `d3fbdccb` → `f7bc68ba` , added `reply_to:flags.0?InputReplyTo` , removed `reply_to_msg_id:flags.0?int` , removed `top_msg_id:flags.9?int`
* `messages.sendMedia` : id `7547c966` → `72ccc23d` , added `reply_to:flags.0?InputReplyTo` , removed `reply_to_msg_id:flags.0?int` , removed `top_msg_id:flags.9?int`
* `messages.sendMessage` : id `1cc20387` → `280d096f` , added `reply_to:flags.0?InputReplyTo` , removed `reply_to_msg_id:flags.0?int` , removed `top_msg_id:flags.9?int`
* `messages.sendMultiMedia` : id `b6f11a1c` → `456e8987` , added `reply_to:flags.0?InputReplyTo` , removed `reply_to_msg_id:flags.0?int` , removed `top_msg_id:flags.9?int`
* `messages.sendScreenshotNotification` : id `c97df020` → `a1405817` , added `reply_to:InputReplyTo` , removed `reply_to_msg_id:int`

**Added types** : `ExportedStoryLink` , `InputReplyTo` , `StoryItem` , `StoryView` , `StoryViews` , `UserStories` , `stories.AllStories` , `stories.Stories` , `stories.StoryViews` , `stories.StoryViewsList` , `stories.UserStories`

## Layer 159

2023-07-20 , [telegramdesktop/tdesktop@29d0c8c2](https://raw.githubusercontent.com/telegramdesktop/tdesktop/29d0c8c2eca5cbb196d8d66910aac0e200a736f1/Telegram/Resources/tl/api.tl) , compared with layer 158

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 6 | 3 | 6 |
| Methods | 2 | 1 | 1 |
| Types | 2 | 1 |  |

**Added constructors** : `inputPrivacyKeyAbout` , `messagePeerVote` , `messagePeerVoteInputOption` , `messagePeerVoteMultiple` , `privacyKeyAbout` , `sponsoredWebPage`

**Removed constructors** : `messageUserVote` , `messageUserVoteInputOption` , `messageUserVoteMultiple`

**Changed constructors**

* `autoDownloadSettings` : id `8efab953` → `baa57628` , added `small_queue_active_operations_max:int` , added `large_queue_active_operations_max:int`
* `messagePeerReaction` : added `my:flags.2?true`
* `messages.votesList` : id `0823f649` → `4899484e` , added `chats:Vector<Chat>` , `votes` from `Vector<MessageUserVote>` to `Vector<MessagePeerVote>`
* `pollResults` : id `dcb82ea3` → `7adf2420` , `recent_voters` from `flags.3?Vector<long>` to `flags.3?Vector<Peer>`
* `sponsoredMessage` : id `fc25b828` → `daafff6b` , added `webpage:flags.9?SponsoredWebPage`
* `updateMessagePollVote` : id `106395c9` → `24f40e77` , added `peer:Peer` , removed `user_id:long`

**Added methods** : `account.invalidateSignInCodes` , `channels.clickSponsoredMessage`

**Removed methods** : `messages.getAllChats`

**Changed methods**

* `updates.getDifference` : id `25939651` → `19c2f763` , added `pts_limit:flags.1?int` , added `qts_limit:flags.2?int`

**Added types** : `MessagePeerVote` , `SponsoredWebPage`

**Removed types** : `MessageUserVote`

## Layer 158

2023-04-11 , [telegramdesktop/tdesktop@c3f20c59](https://raw.githubusercontent.com/telegramdesktop/tdesktop/c3f20c59b59a27c89b06338e1aeacd357e1b9c1f/Telegram/Resources/tl/api.tl) , compared with layer 157

Layer 157 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 12 | 0 | 3 |
| Methods | 14 | 0 | 5 |
| Types | 7 | 0 |  |

**Added constructors** : `bots.botInfo` , `chatlists.chatlistInvite` , `chatlists.chatlistInviteAlready` , `chatlists.chatlistUpdates` , `chatlists.exportedChatlistInvite` , `chatlists.exportedInvites` , `dialogFilterChatlist` , `exportedChatlistInvite` , `inlineQueryPeerTypeBotPM` , `inputChatlistDialogFilter` , `messageActionSetChatWallPaper` , `messageActionSetSameChatWallPaper`

**Changed constructors**

* `channelAdminLogEventActionParticipantJoinByInvite` : id `5cdada77` → `fe9fc158` , added `flags:#` , added `via_chatlist:flags.0?true`
* `keyboardButtonSwitchInline` : id `0568a748` → `93b9fbb5` , added `peer_types:flags.1?Vector<InlineQueryPeerType>`
* `userFull` : id `f8d32aed` → `93eadb53` , added `wallpaper:flags.24?WallPaper`

**Added methods** : `bots.reorderUsernames` , `bots.toggleUsername` , `chatlists.checkChatlistInvite` , `chatlists.deleteExportedInvite` , `chatlists.editExportedInvite` , `chatlists.exportChatlistInvite` , `chatlists.getChatlistUpdates` , `chatlists.getExportedInvites` , `chatlists.getLeaveChatlistSuggestions` , `chatlists.hideChatlistUpdates` , `chatlists.joinChatlistInvite` , `chatlists.joinChatlistUpdates` , `chatlists.leaveChatlist` , `messages.setChatWallPaper`

**Changed methods**

* `account.uploadWallPaper` : id `dd853661` → `e39a8f03` , added `flags:#` , added `for_chat:flags.0?true`
* `bots.getBotInfo` : id `75ec12e6` → `dcd914fd` , added `flags:#` , added `bot:flags.0?InputUser` , result from `Vector<string>` to `bots.BotInfo`
* `bots.setBotInfo` : id `a365df7a` → `10cf3123` , added `bot:flags.2?InputUser` , added `name:flags.3?string`
* `photos.updateProfilePhoto` : id `1c3d5956` → `09e82039` , added `bot:flags.1?InputUser`
* `photos.uploadProfilePhoto` : id `093c9a51` → `0388a3b5` , added `bot:flags.5?InputUser`

**Added types** : `ExportedChatlistInvite` , `InputChatlist` , `bots.BotInfo` , `chatlists.ChatlistInvite` , `chatlists.ChatlistUpdates` , `chatlists.ExportedChatlistInvite` , `chatlists.ExportedInvites`

## Layer 157

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/157.json) , compared with layer 156

Layer 157 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 0 | 1 |
| Methods | 0 | 0 | 0 |
| Types | 0 | 0 |  |

**Changed constructors**

* `messageActionGiftPremium` : id `aba0f5c6` → `c83d6aec` , added `flags:#` , added `crypto_currency:flags.0?string` , added `crypto_amount:flags.0?long`

## Layer 156

2023-03-18 , [tdlib/td@200b334f](https://raw.githubusercontent.com/tdlib/td/200b334f49ce8452707f92818de2c30a2b30a975/td/generate/scheme/telegram_api.tl) , compared with layer 155

The two layers come from different sources ( telegramdesktop/tdesktop and tdlib/td ) , only their API declarations are compared and a few of the differences can be specific to the client and not to the layer

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 1 | 1 |
| Methods | 1 | 0 | 0 |
| Types | 0 | 1 |  |

**Removed constructors** : `null`

**Changed constructors**

* `auth.sentCodeTypeEmailCode` : id `5a159841` → `f450f59b` , added `reset_available_period:flags.3?int` , added `reset_pending_date:flags.4?int` , removed `next_phone_login_date:flags.2?int`

**Added methods** : `auth.resetLoginEmail`

**Removed types** : `Null`

## Layer 155

2023-03-12 , [telegramdesktop/tdesktop@7682ccf6](https://raw.githubusercontent.com/telegramdesktop/tdesktop/7682ccf6a72d19e6395ac5db3dcd0ce4f36c0970/Telegram/Resources/tl/api.tl) , compared with layer 154

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 0 | 1 |
| Methods | 0 | 0 | 0 |
| Types | 0 | 0 |  |

**Added constructors** : `updateGroupInvitePrivacyForbidden`

**Changed constructors**

* `messagePeerReaction` : id `b156fe9c` → `8c79b63c` , added `date:int`

## Layer 154

2023-03-07 , [telegramdesktop/tdesktop@34c1bd95](https://raw.githubusercontent.com/telegramdesktop/tdesktop/34c1bd950e93fa580d5e4f211145041a86702d21/Telegram/Resources/tl/api.tl) , compared with layer 153

Layer 153 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 9 | 1 | 4 |
| Methods | 4 | 0 | 3 |
| Types | 6 | 0 |  |

**Added constructors** : `appWebViewResultUrl` , `botApp` , `botAppNotModified` , `inlineBotWebView` , `inputBotAppID` , `inputBotAppShortName` , `messages.botApp` , `readParticipantDate` , `updateGroupInvitePrivacyForbidden`

**Removed constructors** : `messageActionAttachMenuBotAllowed`

**Changed constructors**

* `config` : id `232566ac` → `cc1a241e` , added `autologin_token:flags.16?string` , removed `phonecalls_enabled:flags.1?true` , removed `ignore_phone_entities:flags.5?true` , removed `pfs_enabled:flags.13?true` , removed `saved_gifs_limit:int` , removed `stickers_faved_limit:int` , removed `pinned_dialogs_count_max:int` , removed `pinned_infolder_count_max:int`
* `messageActionBotAllowed` : id `abe9affe` → `c516d679` , added `flags:#` , added `attach_menu:flags.1?true` , added `app:flags.2?BotApp` , `domain` from `string` to `flags.0?string`
* `messages.botResults` : id `947ca848` → `e021f2f6` , added `switch_webview:flags.3?InlineBotWebView`
* `sponsoredMessage` : id `3a836df8` → `fc25b828` , added `sponsor_info:flags.7?string` , added `additional_info:flags.8?string`

**Added methods** : `bots.getBotInfo` , `bots.setBotInfo` , `messages.getBotApp` , `messages.requestAppWebView`

**Changed methods**

* `messages.getMessageReadParticipants` : id `2c6f97b7` → `31c1c44f` , result from `Vector<long>` to `Vector<ReadParticipantDate>`
* `messages.requestSimpleWebView` : added `from_switch_webview:flags.1?true`
* `messages.setInlineBotResults` : id `eb5ea206` → `bb12a419` , added `switch_webview:flags.4?InlineBotWebView`

**Added types** : `AppWebViewResult` , `BotApp` , `InlineBotWebView` , `InputBotApp` , `ReadParticipantDate` , `messages.BotApp`

## Layer 153

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/153.json) , compared with layer 152

Layer 153 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 2 | 0 | 1 |
| Methods | 3 | 0 | 2 |
| Types | 1 | 0 |  |

**Added constructors** : `help.appConfig` , `help.appConfigNotModified`

**Changed constructors**

* `inputStickerSetItem` : id `ffa0a496` → `32da9e9c` , added `keywords:flags.1?string`

**Added methods** : `stickers.changeSticker` , `stickers.deleteStickerSet` , `stickers.renameStickerSet`

**Changed methods**

* `help.getAppConfig` : id `98914110` → `61e3f854` , added `hash:int` , result from `JSONValue` to `help.AppConfig`
* `stickers.setStickerSetThumb` : id `9a364e30` → `a76a5392` , added `flags:#` , added `thumb_document_id:flags.1?long` , `thumb` from `InputDocument` to `flags.0?InputDocument`

**Added types** : `help.AppConfig`

## Layer 152

2023-02-02 , [telegramdesktop/tdesktop@5b063a18](https://raw.githubusercontent.com/telegramdesktop/tdesktop/5b063a18076325d15f75c65b8d654a69d539d092/Telegram/Resources/tl/api.tl) , compared with layer 151

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 20 | 2 | 9 |
| Methods | 12 | 0 | 4 |
| Types | 8 | 0 |  |

**Added constructors** : `account.autoSaveSettings` , `auth.sentCodeSuccess` , `auth.sentCodeTypeFirebaseSms` , `autoSaveException` , `autoSaveSettings` , `emojiGroup` , `emojiList` , `emojiListNotModified` , `keyboardButtonRequestPeer` , `messageActionRequestedPeer` , `messages.emojiGroups` , `messages.emojiGroupsNotModified` , `messages.translateResult` , `requestPeerTypeBroadcast` , `requestPeerTypeChat` , `requestPeerTypeUser` , `textWithEntities` , `updateAutoSaveSettings` , `videoSizeEmojiMarkup` , `videoSizeStickerMarkup`

**Removed constructors** : `messages.translateNoResult` , `messages.translateResultText`

**Changed constructors**

* `auth.authorization` : id `33fb7bb8` → `2ea2c0d4` , added `future_auth_token:flags.2?bytes`
* `channelFull` : added `translations_disabled:flags2.3?true`
* `chatBannedRights` : added `send_photos:flags.19?true` , added `send_videos:flags.20?true` , added `send_roundvideos:flags.21?true` , added `send_audios:flags.22?true` , added `send_voices:flags.23?true` , added `send_docs:flags.24?true` , added `send_plain:flags.25?true`
* `chatFull` : added `translations_disabled:flags.19?true`
* `codeSettings` : id `8a6469c2` → `ad253d78` , added `allow_firebase:flags.7?true` , added `token:flags.8?string` , added `app_sandbox:flags.8?Bool`
* `inputChatUploadedPhoto` : id `c642724e` → `bdcdaec0` , added `video_emoji_markup:flags.3?VideoSize`
* `inputStorePaymentPremiumSubscription` : added `upgrade:flags.1?true`
* `premiumSubscriptionOption` : id `b6f11ebe` → `5f2d1df2` , added `transaction:flags.3?string`
* `userFull` : added `translations_disabled:flags.23?true`

**Added methods** : `account.deleteAutoSaveExceptions` , `account.getAutoSaveSettings` , `account.getDefaultGroupPhotoEmojis` , `account.getDefaultProfilePhotoEmojis` , `account.saveAutoSaveSettings` , `auth.requestFirebaseSms` , `messages.getEmojiGroups` , `messages.getEmojiProfilePhotoGroups` , `messages.getEmojiStatusGroups` , `messages.searchCustomEmoji` , `messages.sendBotRequestedPeer` , `messages.togglePeerTranslations`

**Changed methods**

* `channels.createChannel` : added `forum:flags.5?true`
* `messages.translateText` : id `24ce6dee` → `63183030` , added `id:flags.0?Vector<int>` , removed `msg_id:flags.0?int` , removed `from_lang:flags.2?string` , `text` from `flags.1?string` to `flags.1?Vector<TextWithEntities>`
* `photos.uploadContactProfilePhoto` : id `b91a83bf` → `e14c4a71` , added `video_emoji_markup:flags.5?VideoSize`
* `photos.uploadProfilePhoto` : id `89f30f69` → `093c9a51` , added `video_emoji_markup:flags.4?VideoSize`

**Added types** : `AutoSaveException` , `AutoSaveSettings` , `EmojiGroup` , `EmojiList` , `RequestPeerType` , `TextWithEntities` , `account.AutoSaveSettings` , `messages.EmojiGroups`

## Layer 151

2022-12-26 , [telegramdesktop/tdesktop@627eba1c](https://raw.githubusercontent.com/telegramdesktop/tdesktop/627eba1c5a5daef06081f64e127d1caab02d0557/Telegram/Resources/tl/api.tl) , compared with layer 150

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 4 | 1 | 14 |
| Methods | 2 | 0 | 3 |
| Types | 0 | 0 |  |

**Added constructors** : `messageActionAttachMenuBotAllowed` , `messageActionSuggestProfilePhoto` , `stickerSetNoCovered` , `updateUser`

**Removed constructors** : `updateUserPhoto`

**Changed constructors**

* `attachMenuBot` : added `request_write_access:flags.2?true`
* `channelFull` : added `participants_hidden:flags2.2?true`
* `documentAttributeCustomEmoji` : added `text_color:flags.1?true`
* `inputMediaDocument` : added `spoiler:flags.2?true`
* `inputMediaDocumentExternal` : added `spoiler:flags.1?true`
* `inputMediaPhoto` : added `spoiler:flags.1?true`
* `inputMediaPhotoExternal` : added `spoiler:flags.1?true`
* `inputMediaUploadedDocument` : added `spoiler:flags.5?true`
* `inputMediaUploadedPhoto` : added `spoiler:flags.2?true`
* `messageMediaDocument` : added `spoiler:flags.4?true`
* `messageMediaPhoto` : added `spoiler:flags.3?true`
* `replyKeyboardMarkup` : added `persistent:flags.4?true`
* `userFull` : id `c4b1fc3f` → `f8d32aed` , added `personal_photo:flags.21?Photo` , added `fallback_photo:flags.22?Photo`
* `userProfilePhoto` : added `personal:flags.2?true`

**Added methods** : `channels.toggleParticipantsHidden` , `photos.uploadContactProfilePhoto`

**Changed methods**

* `messages.toggleBotInAttachMenu` : id `1aee33af` → `69f59d69` , added `flags:#` , added `write_allowed:flags.0?true`
* `photos.updateProfilePhoto` : id `72d4742c` → `1c3d5956` , added `flags:#` , added `fallback:flags.0?true`
* `photos.uploadProfilePhoto` : added `fallback:flags.3?true`

## Layer 150

2022-12-04 , [telegramdesktop/tdesktop@a8c230ab](https://raw.githubusercontent.com/telegramdesktop/tdesktop/a8c230aba3da851fb62a72eda9e6a28ab92d7e9f/Telegram/Resources/tl/api.tl) , compared with layer 149

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 5 | 0 | 5 |
| Methods | 7 | 0 | 3 |
| Types | 2 | 0 |  |

**Added constructors** : `auth.codeTypeFragmentSms` , `auth.sentCodeTypeFragmentSms` , `channelAdminLogEventActionToggleAntiSpam` , `defaultHistoryTTL` , `exportedContactToken`

**Changed constructors**

* `channelFull` : added `antispam:flags2.1?true`
* `dialog` : id `a8edd0f5` → `d58a08c6` , added `ttl_period:flags.5?int`
* `forumTopic` : added `hidden:flags.6?true`
* `messageActionSetMessagesTTL` : id `aa1afbfd` → `3c134d7b` , added `flags:#` , added `auto_setting_from:flags.0?long`
* `messageActionTopicEdit` : id `b18a431c` → `c0944820` , added `hidden:flags.3?Bool`

**Added methods** : `auth.importWebTokenAuthorization` , `channels.reportAntiSpamFalsePositive` , `channels.toggleAntiSpam` , `contacts.exportContactToken` , `contacts.importContactToken` , `messages.getDefaultHistoryTTL` , `messages.setDefaultHistoryTTL`

**Changed methods**

* `channels.createChannel` : id `3d5fb10f` → `91006707` , added `ttl_period:flags.4?int`
* `channels.editForumTopic` : id `6c883e2d` → `f4dfa185` , added `hidden:flags.3?Bool`
* `messages.createChat` : id `09cb126e` → `0034a818` , added `flags:#` , added `ttl_period:flags.0?int`

**Added types** : `DefaultHistoryTTL` , `ExportedContactToken`

## Layer 149

2022-11-22 , [telegramdesktop/tdesktop@983b6af0](https://raw.githubusercontent.com/telegramdesktop/tdesktop/983b6af0b4e84718b870dbc9a44d7294022741ce/Telegram/Resources/tl/api.tl) , compared with layer 148

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 0 | 3 |
| Methods | 1 | 0 | 0 |
| Types | 0 | 0 |  |

**Added constructors** : `updateChannelPinnedTopics`

**Changed constructors**

* `forumTopic` : added `short:flags.5?true`
* `messages.channelMessages` : id `64479808` → `c776ba4e` , added `topics:Vector<ForumTopic>`
* `updateChannelPinnedTopic` : id `f694b0ae` → `192efbe3` , added `pinned:flags.0?true` , `topic_id` from `flags.0?int` to `int`

**Added methods** : `channels.reorderPinnedForumTopics`

## Layer 148

2022-11-01 , [telegramdesktop/tdesktop@6d215d37](https://raw.githubusercontent.com/telegramdesktop/tdesktop/6d215d3729f0eb968d994951ae939c25f3f03393/Telegram/Resources/tl/api.tl) , compared with layer 147

The two layers come from different sources ( tdlib/td and telegramdesktop/tdesktop ) , only their API declarations are compared and a few of the differences can be specific to the client and not to the layer

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 18 | 0 | 12 |
| Methods | 12 | 0 | 15 |
| Types | 4 | 0 |  |

**Added constructors** : `channelAdminLogEventActionChangeUsernames` , `channelAdminLogEventActionCreateTopic` , `channelAdminLogEventActionDeleteTopic` , `channelAdminLogEventActionEditTopic` , `channelAdminLogEventActionPinTopic` , `channelAdminLogEventActionToggleForum` , `forumTopic` , `forumTopicDeleted` , `inputNotifyForumTopic` , `inputStickerSetEmojiDefaultTopicIcons` , `messageActionTopicCreate` , `messageActionTopicEdit` , `messages.forumTopics` , `messages.sponsoredMessagesEmpty` , `notifyForumTopic` , `null` , `updateChannelPinnedTopic` , `username`

**Changed constructors**

* `channel` : id `8261ac61` → `83259464` , added `forum:flags.30?true` , added `flags2:#` , added `usernames:flags2.0?Vector<Username>`
* `channelAdminLogEventsFilter` : added `forums:flags.17?true`
* `chatAdminRights` : added `manage_topics:flags.13?true`
* `chatBannedRights` : added `manage_topics:flags.18?true`
* `messageReplyHeader` : added `forum_topic:flags.3?true`
* `messages.sponsoredMessages` : id `65a4c7d5` → `c9ee1d87` , added `flags:#` , added `posts_between:flags.0?int`
* `sponsoredMessage` : added `show_peer_photo:flags.6?true`
* `updateChannelReadMessagesContents` : id `44bdd535` → `ea29055d` , added `flags:#` , added `top_msg_id:flags.0?int`
* `updateDraftMessage` : id `ee2bb969` → `1b49ec6d` , added `flags:#` , added `top_msg_id:flags.0?int`
* `updateMessageReactions` : id `154798c3` → `5e1b3cb8` , added `flags:#` , added `top_msg_id:flags.0?int`
* `updateUserName` : id `c3f202e0` → `a7848924` , added `usernames:Vector<Username>` , removed `username:string`
* `user` : id `5d99adee` → `8f97c628` , added `flags2:#` , added `usernames:flags2.0?Vector<Username>`

**Added methods** : `account.reorderUsernames` , `account.toggleUsername` , `channels.createForumTopic` , `channels.deactivateAllUsernames` , `channels.deleteTopicHistory` , `channels.editForumTopic` , `channels.getForumTopics` , `channels.getForumTopicsByID` , `channels.reorderUsernames` , `channels.toggleForum` , `channels.toggleUsername` , `channels.updatePinnedForumTopic`

**Changed methods**

* `account.getTheme` : id `8d9d742b` → `3a5869ec` , removed `document_id:long`
* `messages.forwardMessages` : id `cc30290b` → `c661bbc4` , added `top_msg_id:flags.9?int`
* `messages.getSearchCounters` : id `732eef00` → `00ae7cc1` , added `flags:#` , added `top_msg_id:flags.0?int`
* `messages.getUnreadMentions` : id `46578472` → `f107e790` , added `flags:#` , added `top_msg_id:flags.0?int`
* `messages.getUnreadReactions` : id `e85bae1a` → `3223495b` , added `flags:#` , added `top_msg_id:flags.0?int`
* `messages.prolongWebView` : id `ea5fbcce` → `7ff34309` , added `top_msg_id:flags.9?int`
* `messages.readMentions` : id `0f0189d3` → `36e5bf4d` , added `flags:#` , added `top_msg_id:flags.0?int`
* `messages.readReactions` : id `82e251d7` → `54aa7f8e` , added `flags:#` , added `top_msg_id:flags.0?int`
* `messages.requestWebView` : id `fc87a53c` → `178b480b` , added `top_msg_id:flags.9?int`
* `messages.saveDraft` : id `bc39e14b` → `b4331e3f` , added `top_msg_id:flags.2?int`
* `messages.sendInlineBotResult` : id `7aa11297` → `d3fbdccb` , added `top_msg_id:flags.9?int`
* `messages.sendMedia` : id `e25ff8e0` → `7547c966` , added `top_msg_id:flags.9?int`
* `messages.sendMessage` : id `0d9d75a4` → `1cc20387` , added `top_msg_id:flags.9?int`
* `messages.sendMultiMedia` : id `f803138f` → `b6f11a1c` , added `top_msg_id:flags.9?int`
* `messages.unpinAllMessages` : id `f025bc8b` → `ee22b9a8` , added `flags:#` , added `top_msg_id:flags.0?int`

**Added types** : `ForumTopic` , `Null` , `Username` , `messages.ForumTopics`

## Layer 147

2022-09-26 , [tdlib/td@7ccaaf3b](https://raw.githubusercontent.com/tdlib/td/7ccaaf3b706b03fbafb7daec0d1cb5d595c0aa1b/td/generate/scheme/telegram_api.tl) , compared with layer 146

The two layers come from different sources ( telegramdesktop/tdesktop and tdlib/td ) , only their API declarations are compared and a few of the differences can be specific to the client and not to the layer

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 1 | 2 |
| Methods | 0 | 0 | 0 |
| Types | 1 | 1 |  |

**Added constructors** : `stickerKeyword`

**Removed constructors** : `null`

**Changed constructors**

* `messages.stickerSet` : id `b60a24a6` → `6e153f16` , added `keywords:Vector<StickerKeyword>`
* `stickerSetFullCovered` : id `1aed5ee5` → `40d13c0e` , added `keywords:Vector<StickerKeyword>`

**Added types** : `StickerKeyword`

**Removed types** : `Null`

## Layer 146

2022-09-12 , [telegramdesktop/tdesktop@2523d6e8](https://raw.githubusercontent.com/telegramdesktop/tdesktop/2523d6e8d80491d578c001decf2735d73e2d23ed/Telegram/Resources/tl/api.tl) , compared with layer 145

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 3 | 0 | 2 |
| Methods | 1 | 0 | 0 |
| Types | 1 | 0 |  |

**Added constructors** : `messageExtendedMedia` , `messageExtendedMediaPreview` , `updateMessageExtendedMedia`

**Changed constructors**

* `inputMediaInvoice` : id `d9799874` → `8eb5a6d5` , added `extended_media:flags.2?InputMedia`
* `messageMediaInvoice` : id `84551347` → `f6a548d3` , added `extended_media:flags.4?MessageExtendedMedia`

**Added methods** : `messages.getExtendedMedia`

**Added types** : `MessageExtendedMedia`

## Layer 145

2022-09-02 , [telegramdesktop/tdesktop@9bb2bb09](https://raw.githubusercontent.com/telegramdesktop/tdesktop/9bb2bb09b9d1f8f705456a7e8bf7ad17b8f452cd/Telegram/Resources/tl/api.tl) , compared with layer 144

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 31 | 0 | 11 |
| Methods | 8 | 1 | 12 |
| Types | 10 | 0 |  |

**Added constructors** : `account.emailVerified` , `account.emailVerifiedLogin` , `account.emojiStatuses` , `account.emojiStatusesNotModified` , `auth.sentCodeTypeEmailCode` , `auth.sentCodeTypeSetUpEmailRequired` , `chatReactionsAll` , `chatReactionsNone` , `chatReactionsSome` , `emailVerificationApple` , `emailVerificationCode` , `emailVerificationGoogle` , `emailVerifyPurposeLoginChange` , `emailVerifyPurposeLoginSetup` , `emailVerifyPurposePassport` , `emojiStatus` , `emojiStatusEmpty` , `emojiStatusUntil` , `inputStickerSetEmojiDefaultStatuses` , `inputStickerSetEmojiGenericAnimations` , `messages.reactions` , `messages.reactionsNotModified` , `premiumSubscriptionOption` , `reactionCustomEmoji` , `reactionEmoji` , `reactionEmpty` , `sendAsPeer` , `updateMoveStickerSetToTop` , `updateRecentEmojiStatuses` , `updateRecentReactions` , `updateUserEmojiStatus`

**Changed constructors**

* `account.password` : id `185b184f` → `957b50fb` , added `login_email_pattern:flags.6?string`
* `channelAdminLogEventActionChangeAvailableReactions` : id `9cf7f76a` → `be4e0ef8` , `prev_value` from `Vector<string>` to `ChatReactions` , `new_value` from `Vector<string>` to `ChatReactions`
* `channelFull` : id `ea68a619` → `f2355507` , `available_reactions` from `flags.30?Vector<string>` to `flags.30?ChatReactions`
* `channels.sendAsPeers` : id `8356cda9` → `f496b0c6` , `peers` from `Vector<Peer>` to `Vector<SendAsPeer>`
* `chatFull` : id `d18ee226` → `c9d31138` , `available_reactions` from `flags.18?Vector<string>` to `flags.18?ChatReactions`
* `config` : id `330b4067` → `232566ac` , added `reactions_default:flags.15?Reaction`
* `help.premiumPromo` : id `8a4f3c29` → `5334759c` , added `period_options:Vector<PremiumSubscriptionOption>` , removed `currency:string` , removed `monthly_amount:long`
* `messagePeerReaction` : id `51b67eff` → `b156fe9c` , `reaction` from `string` to `Reaction`
* `reactionCount` : id `6fb250d1` → `a3d1cb80` , added `chosen_order:flags.0?int` , removed `chosen:flags.0?true` , `reaction` from `string` to `Reaction`
* `updateStickerSets` : id `43ae3dec` → `31c24808` , added `flags:#` , added `masks:flags.0?true` , added `emojis:flags.1?true`
* `user` : id `3ff6ecb0` → `5d99adee` , added `emoji_status:flags.30?EmojiStatus`

**Added methods** : `account.clearRecentEmojiStatuses` , `account.getDefaultEmojiStatuses` , `account.getRecentEmojiStatuses` , `account.updateEmojiStatus` , `messages.clearRecentReactions` , `messages.getRecentReactions` , `messages.getTopReactions` , `messages.reportReaction`

**Removed methods** : `payments.requestRecurringPayment`

**Changed methods**

* `account.sendVerifyEmailCode` : id `7011509f` → `98e037bb` , added `purpose:EmailVerifyPurpose`
* `account.verifyEmail` : id `ecba39db` → `032da4cf` , added `purpose:EmailVerifyPurpose` , added `verification:EmailVerification` , removed `email:string` , removed `code:string` , result from `Bool` to `account.EmailVerified`
* `auth.signIn` : id `bcd51581` → `8d52a951` , added `flags:#` , added `email_verification:flags.1?EmailVerification` , `phone_code` from `string` to `flags.0?string`
* `messages.getMessageReactionsList` : id `e0ee6b77` → `461b3f48` , `reaction` from `flags.0?string` to `flags.0?Reaction`
* `messages.requestSimpleWebView` : id `6abb2f73` → `299bec8e` , added `platform:string`
* `messages.requestWebView` : id `91b15831` → `fc87a53c` , added `platform:string`
* `messages.sendMedia` : added `update_stickersets_order:flags.15?true`
* `messages.sendMessage` : added `update_stickersets_order:flags.15?true`
* `messages.sendMultiMedia` : added `update_stickersets_order:flags.15?true`
* `messages.sendReaction` : id `25690ce4` → `d30d78d4` , added `add_to_recent:flags.2?true` , `reaction` from `flags.0?string` to `flags.0?Vector<Reaction>`
* `messages.setChatAvailableReactions` : id `14050ea6` → `feb16771` , `available_reactions` from `Vector<string>` to `ChatReactions`
* `messages.setDefaultReaction` : id `d960c4d4` → `4f47a016` , `reaction` from `string` to `Reaction`

**Added types** : `ChatReactions` , `EmailVerification` , `EmailVerifyPurpose` , `EmojiStatus` , `PremiumSubscriptionOption` , `Reaction` , `SendAsPeer` , `account.EmailVerified` , `account.EmojiStatuses` , `messages.Reactions`

## Layer 144

2022-08-03 , [telegramdesktop/tdesktop@c5702f08](https://raw.githubusercontent.com/telegramdesktop/tdesktop/c5702f0887044dd6483dc7f031e66949cff993ee/Telegram/Resources/tl/api.tl) , compared with layer 143

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 13 | 0 | 5 |
| Methods | 3 | 1 | 6 |
| Types | 3 | 0 |  |

**Added constructors** : `documentAttributeCustomEmoji` , `inputPrivacyKeyVoiceMessages` , `inputStickerSetPremiumGifts` , `inputStorePaymentGiftPremium` , `inputStorePaymentPremiumSubscription` , `inputWebFileAudioAlbumThumbLocation` , `messageActionGiftPremium` , `messageEntityCustomEmoji` , `paymentFormMethod` , `premiumGiftOption` , `privacyKeyVoiceMessages` , `stickerSetFullCovered` , `updateReadFeaturedEmojiStickers`

**Changed constructors**

* `messages.featuredStickers` : id `84c02310` → `be382906` , added `flags:#` , added `premium:flags.0?true`
* `payments.paymentForm` : id `b0133b37` → `a0058751` , added `additional_methods:flags.6?Vector<PaymentFormMethod>` , `saved_credentials` from `flags.1?PaymentSavedCredentials` to `flags.1?Vector<PaymentSavedCredentials>`
* `stickerSet` : id `d7df217a` → `2dd14edc` , added `emojis:flags.7?true` , added `thumb_document_id:flags.8?long`
* `updateStickerSetsOrder` : added `emojis:flags.1?true`
* `userFull` : id `8c72ea81` → `c4b1fc3f` , added `voice_messages_forbidden:flags.20?true` , added `premium_gifts:flags.19?Vector<PremiumGiftOption>`

**Added methods** : `messages.getCustomEmojiDocuments` , `messages.getEmojiStickers` , `messages.getFeaturedEmojiStickers`

**Removed methods** : `payments.restorePlayMarketReceipt`

**Changed methods**

* `account.deleteAccount` : id `418d4e0b` → `a2c0cf74` , added `flags:#` , added `password:flags.0?InputCheckPasswordSRP`
* `messages.getArchivedStickers` : added `emojis:flags.1?true`
* `messages.reorderStickerSets` : added `emojis:flags.1?true`
* `payments.assignAppStoreTransaction` : id `0fec13c6` → `80ed747d` , added `purpose:InputStorePaymentPurpose` , removed `flags:#` , removed `restore:flags.0?true` , removed `transaction_id:string`
* `payments.assignPlayMarketTransaction` : id `4faa4aed` → `dffd50d3` , added `receipt:DataJSON` , added `purpose:InputStorePaymentPurpose` , removed `purchase_token:string`
* `payments.canPurchasePremium` : id `aa6a90c8` → `9fc19eb6` , added `purpose:InputStorePaymentPurpose`

**Added types** : `InputStorePaymentPurpose` , `PaymentFormMethod` , `PremiumGiftOption`

## Layer 143

2022-06-08 , [telegramdesktop/tdesktop@aaf13833](https://raw.githubusercontent.com/telegramdesktop/tdesktop/aaf1383304bb143c1682c424f92f5f3e18748b50/Telegram/Resources/tl/api.tl) , compared with layer 142

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 4 | 0 | 12 |
| Methods | 8 | 0 | 7 |
| Types | 2 | 0 |  |

**Added constructors** : `dialogFilterDefault` , `help.premiumPromo` , `messages.transcribedAudio` , `updateTranscribedAudio`

**Changed constructors**

* `attachMenuBot` : added `has_settings:flags.1?true`
* `autoDownloadSettings` : id `e04232f3` → `8efab953` , `video_size_max` from `int` to `long` , `file_size_max` from `int` to `long`
* `document` : id `1e87342b` → `8fd4c4d8` , `size` from `int` to `long`
* `encryptedFile` : id `4a70994c` → `a8008cd8` , `size` from `int` to `long`
* `fileHash` : id `6242c773` → `f39b035c` , `offset` from `int` to `long`
* `invoice` : id `0cd886e0` → `3e85a91b` , added `recurring:flags.9?true` , added `recurring_terms_url:flags.9?string`
* `messageActionPaymentSent` : id `40699cd0` → `96163f56` , added `flags:#` , added `recurring_init:flags.2?true` , added `recurring_used:flags.3?true` , added `invoice_slug:flags.0?string`
* `messageActionPaymentSentMe` : added `recurring_init:flags.2?true` , added `recurring_used:flags.3?true`
* `messageMediaDocument` : added `nopremium:flags.3?true`
* `payments.paymentForm` : removed `test:flags.6?true`
* `secureFile` : id `e0277a62` → `7d09c27e` , `size` from `int` to `long`
* `user` : added `attach_menu_enabled:flags.29?true`

**Added methods** : `help.getPremiumPromo` , `messages.rateTranscribedAudio` , `messages.transcribeAudio` , `payments.assignAppStoreTransaction` , `payments.assignPlayMarketTransaction` , `payments.canPurchasePremium` , `payments.requestRecurringPayment` , `payments.restorePlayMarketReceipt`

**Changed methods**

* `account.initTakeoutSession` : id `f05b4804` → `8ef3eab0` , `file_max_size` from `flags.5?int` to `flags.5?long`
* `messages.getDocumentByHash` : id `338e2464` → `b1f2061f` , `size` from `int` to `long`
* `payments.exportInvoice` : id `fa7b08fd` → `0f91b065` , removed `user_id:InputUser`
* `upload.getCdnFile` : id `2000bcc3` → `395f69da` , `offset` from `int` to `long`
* `upload.getCdnFileHashes` : id `4da54231` → `91dc3f31` , `offset` from `int` to `long`
* `upload.getFile` : id `b15a9afc` → `be5335be` , `offset` from `int` to `long`
* `upload.getFileHashes` : id `c7025931` → `9156982a` , `offset` from `int` to `long`

**Added types** : `help.PremiumPromo` , `messages.TranscribedAudio`

## Layer 142

2022-05-19 , [telegramdesktop/tdesktop@4665ea28](https://raw.githubusercontent.com/telegramdesktop/tdesktop/4665ea28544cdf8dfa5ac91f184997291ba038a8/Telegram/Resources/tl/api.tl) , compared with layer 141

Layer 141 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 0 | 1 |
| Methods | 0 | 0 | 0 |
| Types | 0 | 0 |  |

**Changed constructors**

* `phoneConnection` : id `9d4c17c0` → `9cc123c7` , added `flags:#` , added `tcp:flags.0?true`

## Layer 141

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/141.json) , compared with layer 140

Layer 141 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

No declaration changed

## Layer 140

2022-04-07 , [telegramdesktop/tdesktop@84cd5b92](https://raw.githubusercontent.com/telegramdesktop/tdesktop/84cd5b927885e2a996a49b6c88016dbe670c3e3a/Telegram/Resources/tl/api.tl) , compared with layer 139

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 28 | 0 | 7 |
| Methods | 15 | 0 | 1 |
| Types | 12 | 0 |  |

**Added constructors** : `account.savedRingtone` , `account.savedRingtoneConverted` , `account.savedRingtones` , `account.savedRingtonesNotModified` , `attachMenuBot` , `attachMenuBotIcon` , `attachMenuBotIconColor` , `attachMenuBots` , `attachMenuBotsBot` , `attachMenuBotsNotModified` , `botMenuButton` , `botMenuButtonCommands` , `botMenuButtonDefault` , `keyboardButtonSimpleWebView` , `keyboardButtonWebView` , `messageActionWebViewDataSent` , `messageActionWebViewDataSentMe` , `notificationSoundDefault` , `notificationSoundLocal` , `notificationSoundNone` , `notificationSoundRingtone` , `simpleWebViewResultUrl` , `updateAttachMenuBots` , `updateBotMenuButton` , `updateSavedRingtones` , `updateWebViewResultSent` , `webViewMessageSent` , `webViewResultUrl`

**Changed constructors**

* `botInfo` : id `1b74b335` → `e4169b5d` , added `menu_button:BotMenuButton`
* `channelFull` : id `e13c3d20` → `ea68a619` , added `flags2:#` , added `can_delete_channel:flags2.0?true`
* `chat` : removed `kicked:flags.1?true`
* `inputPeerNotifySettings` : id `9c3d198e` → `df1f002b` , `sound` from `flags.3?string` to `flags.3?NotificationSound`
* `peerNotifySettings` : id `af509d20` → `a83b0426` , added `ios_sound:flags.3?NotificationSound` , added `android_sound:flags.4?NotificationSound` , added `other_sound:flags.5?NotificationSound` , removed `sound:flags.3?string`
* `user` : added `bot_attach_menu:flags.27?true`
* `userFull` : id `cf366521` → `8c72ea81` , added `bot_group_admin_rights:flags.17?ChatAdminRights` , added `bot_broadcast_admin_rights:flags.18?ChatAdminRights`

**Added methods** : `account.getSavedRingtones` , `account.saveRingtone` , `account.uploadRingtone` , `bots.getBotMenuButton` , `bots.setBotBroadcastDefaultAdminRights` , `bots.setBotGroupDefaultAdminRights` , `bots.setBotMenuButton` , `messages.getAttachMenuBot` , `messages.getAttachMenuBots` , `messages.prolongWebView` , `messages.requestSimpleWebView` , `messages.requestWebView` , `messages.sendWebViewData` , `messages.sendWebViewResultMessage` , `messages.toggleBotInAttachMenu`

**Changed methods**

* `channels.deleteHistory` : id `af369d42` → `9baa9647` , added `flags:#` , added `for_everyone:flags.0?true` , result from `Bool` to `Updates`

**Added types** : `AttachMenuBot` , `AttachMenuBotIcon` , `AttachMenuBotIconColor` , `AttachMenuBots` , `AttachMenuBotsBot` , `BotMenuButton` , `NotificationSound` , `SimpleWebViewResult` , `WebViewMessageSent` , `WebViewResult` , `account.SavedRingtone` , `account.SavedRingtones`

## Layer 139

2022-02-27 , [telegramdesktop/tdesktop@40ed4559](https://raw.githubusercontent.com/telegramdesktop/tdesktop/40ed4559c4e45774ba3e67943c24cd3e637b5b0f/Telegram/Resources/tl/api.tl) , compared with layer 138

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 5 | 0 | 2 |
| Methods | 4 | 0 | 2 |
| Types | 3 | 0 |  |

**Added constructors** : `groupCallStreamChannel` , `inputReportReasonIllegalDrugs` , `inputReportReasonPersonalDetails` , `phone.groupCallStreamChannels` , `phone.groupCallStreamRtmpUrl`

**Changed constructors**

* `groupCall` : added `rtmp_stream:flags.12?true` , added `listeners_hidden:flags.13?true`
* `stickerSet` : added `videos:flags.6?true` , removed `gifs:flags.6?true`

**Added methods** : `contacts.resolvePhone` , `messages.searchSentMedia` , `phone.getGroupCallStreamChannels` , `phone.getGroupCallStreamRtmpUrl`

**Changed methods**

* `phone.createGroupCall` : added `rtmp_stream:flags.2?true`
* `stickers.createStickerSet` : added `videos:flags.4?true`

**Added types** : `GroupCallStreamChannel` , `phone.GroupCallStreamChannels` , `phone.GroupCallStreamRtmpUrl`

## Layer 138

2022-01-28 , [telegramdesktop/tdesktop@581b84af](https://raw.githubusercontent.com/telegramdesktop/tdesktop/581b84afe07951331c158eaa07f3fb1e8d5dc266/Telegram/Resources/tl/api.tl) , compared with layer 137

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 3 | 1 | 4 |
| Methods | 3 | 0 | 1 |
| Types | 2 | 1 |  |

**Added constructors** : `messagePeerReaction` , `messages.translateNoResult` , `messages.translateResultText`

**Removed constructors** : `messageUserReaction`

**Changed constructors**

* `dialog` : id `2c171f72` → `a8edd0f5` , added `unread_reactions_count:int`
* `messageReactions` : id `087b6e36` → `4f2b9479` , added `recent_reactions:flags.1?Vector<MessagePeerReaction>` , removed `recent_reactons:flags.1?Vector<MessageUserReaction>`
* `messages.messageReactionsList` : id `a366923c` → `31bd492d` , added `chats:Vector<Chat>` , `reactions` from `Vector<MessageUserReaction>` to `Vector<MessagePeerReaction>`
* `stickerSet` : added `gifs:flags.6?true`

**Added methods** : `messages.getUnreadReactions` , `messages.readReactions` , `messages.translateText`

**Changed methods**

* `messages.sendReaction` : added `big:flags.1?true`

**Added types** : `MessagePeerReaction` , `messages.TranslatedText`

**Removed types** : `MessageUserReaction`

## Layer 137

2022-01-14 , [telegramdesktop/tdesktop@718ba2d0](https://raw.githubusercontent.com/telegramdesktop/tdesktop/718ba2d0e379ed065e5c5bc32e2e2048da4c953c/Telegram/Resources/tl/api.tl) , compared with layer 136

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 0 | 1 |
| Methods | 0 | 0 | 0 |
| Types | 0 | 0 |  |

**Changed constructors**

* `availableReaction` : id `021d7c4b` → `c077ec01` , added `around_animation:flags.1?Document` , added `center_icon:flags.1?Document`

## Layer 136

2021-12-29 , [telegramdesktop/tdesktop@118072db](https://raw.githubusercontent.com/telegramdesktop/tdesktop/118072db77553a070fb740a961aedfef323f72ef/Telegram/Resources/tl/api.tl) , compared with layer 135

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 10 | 0 | 4 |
| Methods | 6 | 0 | 4 |
| Types | 6 | 0 |  |

**Added constructors** : `availableReaction` , `channelAdminLogEventActionChangeAvailableReactions` , `messageEntitySpoiler` , `messageReactions` , `messageUserReaction` , `messages.availableReactions` , `messages.availableReactionsNotModified` , `messages.messageReactionsList` , `reactionCount` , `updateMessageReactions`

**Changed constructors**

* `channelFull` : id `56662e2e` → `e13c3d20` , added `available_reactions:flags.30?Vector<string>`
* `chatFull` : id `46a6ffb4` → `d18ee226` , added `available_reactions:flags.18?Vector<string>`
* `message` : id `85d6cbe2` → `38116ee0` , added `reactions:flags.20?MessageReactions`
* `sponsoredMessage` : id `d151e19a` → `3a836df8` , added `chat_invite:flags.4?ChatInvite` , added `chat_invite_hash:flags.4?string` , `from_id` from `Peer` to `flags.3?Peer`

**Added methods** : `messages.getAvailableReactions` , `messages.getMessageReactionsList` , `messages.getMessagesReactions` , `messages.sendReaction` , `messages.setChatAvailableReactions` , `messages.setDefaultReaction`

**Changed methods**

* `messages.forwardMessages` : added `noforwards:flags.14?true`
* `messages.sendMedia` : added `noforwards:flags.14?true`
* `messages.sendMessage` : added `noforwards:flags.14?true`
* `messages.sendMultiMedia` : added `noforwards:flags.14?true`

**Added types** : `AvailableReaction` , `MessageReactions` , `MessageUserReaction` , `ReactionCount` , `messages.AvailableReactions` , `messages.MessageReactionsList`

## Layer 135

2021-11-26 , [telegramdesktop/tdesktop@b634ebab](https://raw.githubusercontent.com/telegramdesktop/tdesktop/b634ebab78d3e0322faa9927bdcc47f0c2c1e1b9/Telegram/Resources/tl/api.tl) , compared with layer 134

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 11 | 0 | 12 |
| Methods | 7 | 1 | 10 |
| Types | 4 | 0 |  |

**Added constructors** : `auth.codeTypeMissedCall` , `auth.loggedOut` , `auth.sentCodeTypeMissedCall` , `channelAdminLogEventActionSendMessage` , `channelAdminLogEventActionToggleNoForwards` , `channels.sendAsPeers` , `inputKeyboardButtonUserProfile` , `keyboardButtonUserProfile` , `messages.peerSettings` , `messages.stickerSetNotModified` , `users.userFull`

**Changed constructors**

* `account.authorizations` : id `1250abde` → `4bff8ea0` , added `authorization_ttl_days:int`
* `auth.authorization` : id `cd050916` → `33fb7bb8` , added `setup_password_required:flags.1?true` , added `otherwise_relogin_days:flags.1?int`
* `authorization` : added `encrypted_requests_disabled:flags.3?true` , added `call_requests_disabled:flags.4?true`
* `channel` : added `noforwards:flags.27?true`
* `channelAdminLogEventsFilter` : added `send:flags.16?true`
* `channelFull` : id `59cff963` → `56662e2e` , added `default_send_as:flags.29?Peer`
* `channelParticipantSelf` : added `via_request:flags.0?true` , removed `via_invite:flags.0?true`
* `chat` : added `noforwards:flags.25?true`
* `codeSettings` : id `debebe83` → `8a6469c2` , added `allow_missed_call:flags.5?true` , added `logout_tokens:flags.6?Vector<bytes>`
* `message` : added `noforwards:flags.26?true`
* `peerSettings` : id `733f2961` → `a518110d` , added `request_chat_broadcast:flags.10?true` , added `request_chat_title:flags.9?string` , added `request_chat_date:flags.9?int`
* `userFull` : id `d697ff05` → `cf366521` , added `id:long` , added `private_forward_name:flags.16?string` , removed `user:User`

**Added methods** : `account.changeAuthorizationSettings` , `account.setAuthorizationTTL` , `channels.deleteParticipantHistory` , `channels.getSendAs` , `messages.hideAllChatJoinRequests` , `messages.saveDefaultSendAs` , `messages.toggleNoForwards`

**Removed methods** : `channels.deleteUserHistory`

**Changed methods**

* `auth.logOut` : id `5717da40` → `3e72ba19` , result from `Bool` to `auth.LoggedOut`
* `channels.reportSpam` : id `fe087810` → `f44a8315` , added `participant:InputPeer` , removed `user_id:InputUser`
* `messages.forwardMessages` : id `d9fee60e` → `cc30290b` , added `send_as:flags.13?InputPeer`
* `messages.getPeerSettings` : id `3672e09c` → `efd9a6a2` , result from `PeerSettings` to `messages.PeerSettings`
* `messages.getStickerSet` : id `2619a90e` → `c8a0ec74` , added `hash:int`
* `messages.sendInlineBotResult` : id `220815b0` → `7aa11297` , added `send_as:flags.13?InputPeer`
* `messages.sendMedia` : id `3491eba9` → `e25ff8e0` , added `send_as:flags.13?InputPeer`
* `messages.sendMessage` : id `520c3870` → `0d9d75a4` , added `send_as:flags.13?InputPeer`
* `messages.sendMultiMedia` : id `cc0110cb` → `f803138f` , added `send_as:flags.13?InputPeer`
* `users.getFullUser` : id `ca30a5b1` → `b60f5918` , result from `UserFull` to `users.UserFull`

**Added types** : `auth.LoggedOut` , `channels.SendAsPeers` , `messages.PeerSettings` , `users.UserFull`

## Layer 134

2021-10-29 , [telegramdesktop/tdesktop@f839c7f2](https://raw.githubusercontent.com/telegramdesktop/tdesktop/f839c7f2bb3ad627be437ed067ca5d3bafc9457e/Telegram/Resources/tl/api.tl) , compared with layer 133

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 8 | 3 | 8 |
| Methods | 3 | 1 | 8 |
| Types | 4 | 2 |  |

**Added constructors** : `channelAdminLogEventActionParticipantJoinByRequest` , `messageActionChatJoinedByRequest` , `messages.searchResultsCalendar` , `messages.searchResultsPositions` , `searchResultPosition` , `searchResultsCalendarPeriod` , `updateBotChatInviteRequester` , `updatePendingJoinRequests`

**Removed constructors** : `account.chatThemes` , `account.chatThemesNotModified` , `chatTheme`

**Changed constructors**

* `channelFull` : id `e9b27a17` → `59cff963` , added `requests_pending:flags.28?int` , added `recent_requesters:flags.28?Vector<long>`
* `channelParticipantSelf` : id `28a8bc67` → `35a8bfa7` , added `flags:#` , added `via_invite:flags.0?true`
* `chatFull` : id `4dbdc099` → `46a6ffb4` , added `requests_pending:flags.17?int` , added `recent_requesters:flags.17?Vector<long>`
* `chatInvite` : id `dfc2f58e` → `300c44c1` , added `request_needed:flags.6?true` , added `about:flags.5?string`
* `chatInviteExported` : id `b18105e8` → `0ab4a819` , added `request_needed:flags.6?true` , added `requested:flags.7?int` , added `title:flags.8?string`
* `chatInviteImporter` : id `0b5cd5f4` → `8c5adfd9` , added `flags:#` , added `requested:flags.0?true` , added `about:flags.2?string` , added `approved_by:flags.1?long`
* `sponsoredMessage` : id `2a3c381f` → `d151e19a` , added `channel_post:flags.2?int`
* `theme` : id `e802b8dc` → `a00e67d6` , added `emoticon:flags.6?string` , `settings` from `flags.3?ThemeSettings` to `flags.3?Vector<ThemeSettings>`

**Added methods** : `messages.getSearchResultsCalendar` , `messages.getSearchResultsPositions` , `messages.hideChatJoinRequest`

**Removed methods** : `messages.getStatsURL`

**Changed methods**

* `account.createTheme` : id `8432c21f` → `652e4400` , `settings` from `flags.3?InputThemeSettings` to `flags.3?Vector<InputThemeSettings>`
* `account.getChatThemes` : id `d6d71d7b` → `d638de89` , `hash` from `int` to `long` , result from `account.ChatThemes` to `account.Themes`
* `account.installTheme` : id `7ae43737` → `c727bb3b` , added `base_theme:flags.3?BaseTheme` , `format` from `flags.1?string` to `flags.2?string` , parameters reordered
* `account.updateTheme` : id `5cb367d5` → `2bf40ccc` , `settings` from `flags.3?InputThemeSettings` to `flags.3?Vector<InputThemeSettings>`
* `messages.deleteHistory` : id `1c015b09` → `b08f922a` , added `min_date:flags.2?int` , added `max_date:flags.3?int`
* `messages.editExportedChatInvite` : id `02e4ffbe` → `bdca2f75` , added `request_needed:flags.3?Bool` , added `title:flags.4?string`
* `messages.exportChatInvite` : id `14b9bcd7` → `a02ce5d5` , added `request_needed:flags.3?true` , added `title:flags.4?string`
* `messages.getChatInviteImporters` : id `26fb7289` → `df04dd4e` , added `flags:#` , added `requested:flags.0?true` , added `q:flags.2?string` , `link` from `string` to `flags.1?string`

**Added types** : `SearchResultsCalendarPeriod` , `SearchResultsPosition` , `messages.SearchResultsCalendar` , `messages.SearchResultsPositions`

**Removed types** : `ChatTheme` , `account.ChatThemes`

## Layer 133

2021-09-17 , [telegramdesktop/tdesktop@35356a17](https://raw.githubusercontent.com/telegramdesktop/tdesktop/35356a17363b351f149e68b9e2dce939d7a7302a/Telegram/Resources/tl/api.tl) , compared with layer 132

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 4 | 0 | 128 |
| Methods | 1 | 0 | 38 |
| Types | 0 | 0 |  |

**Added constructors** : `inputBotInlineMessageID64` , `inputStickerSetAnimatedEmojiAnimations` , `sendMessageEmojiInteraction` , `sendMessageEmojiInteractionSeen`

**Changed constructors**

* `account.themes` : id `7f676421` → `9a3d8c6d` , `hash` from `int` to `long`
* `account.wallPapers` : id `702b65a9` → `cdc3858c` , `hash` from `int` to `long`
* `auth.exportedAuthorization` : id `df969c2d` → `b434e2b8` , `id` from `int` to `long`
* `botInfo` : id `98e81d3a` → `1b74b335` , `user_id` from `int` to `long`
* `channel` : id `d31a961e` → `8261ac61` , removed `version:int` , `id` from `int` to `long`
* `channelAdminLogEvent` : id `3b5a3e40` → `1fad68cd` , `user_id` from `int` to `long`
* `channelAdminLogEventActionChangeLinkedChat` : id `a26f881b` → `050c7ac8` , `prev_value` from `int` to `long` , `new_value` from `int` to `long`
* `channelForbidden` : id `289da732` → `17d493d5` , `id` from `int` to `long`
* `channelFull` : id `2f532f3c` → `e9b27a17` , `id` from `int` to `long` , `migrated_from_chat_id` from `flags.4?int` to `flags.4?long` , `linked_chat_id` from `flags.14?int` to `flags.14?long`
* `channelParticipant` : id `15ebac1d` → `c00c07c0` , `user_id` from `int` to `long`
* `channelParticipantAdmin` : id `ccbebbaf` → `34c3bb53` , `user_id` from `int` to `long` , `inviter_id` from `flags.1?int` to `flags.1?long` , `promoted_by` from `int` to `long`
* `channelParticipantBanned` : id `50a1dfd6` → `6df8014e` , `kicked_by` from `int` to `long`
* `channelParticipantCreator` : id `447dca4b` → `2fe601d3` , `user_id` from `int` to `long`
* `channelParticipantSelf` : id `a3289a6d` → `28a8bc67` , `user_id` from `int` to `long` , `inviter_id` from `int` to `long`
* `chat` : id `3bda1bde` → `41cbf256` , `id` from `int` to `long`
* `chatAdminWithInvites` : id `dfd2330f` → `f2ecef23` , `admin_id` from `int` to `long`
* `chatEmpty` : id `9ba2d800` → `29562865` , `id` from `int` to `long`
* `chatForbidden` : id `07328bdb` → `6592a1a7` , `id` from `int` to `long`
* `chatFull` : id `49a0a5d9` → `4dbdc099` , `id` from `int` to `long`
* `chatInviteExported` : id `6e24fc9d` → `b18105e8` , `admin_id` from `int` to `long`
* `chatInviteImporter` : id `1e3e6680` → `0b5cd5f4` , `user_id` from `int` to `long`
* `chatParticipant` : id `c8d7493e` → `c02d4007` , `user_id` from `int` to `long` , `inviter_id` from `int` to `long`
* `chatParticipantAdmin` : id `e2d6e436` → `a0933f5b` , `user_id` from `int` to `long` , `inviter_id` from `int` to `long`
* `chatParticipantCreator` : id `da13538a` → `e46bcee4` , `user_id` from `int` to `long`
* `chatParticipants` : id `3f460fed` → `3cbc93f8` , `chat_id` from `int` to `long`
* `chatParticipantsForbidden` : id `fc900c2b` → `8763d3e1` , `chat_id` from `int` to `long`
* `contact` : id `f911c994` → `145ade0b` , `user_id` from `int` to `long`
* `contactStatus` : id `d3680c61` → `16d9703b` , `user_id` from `int` to `long`
* `encryptedChat` : id `fa56ce36` → `61f0d4c7` , `admin_id` from `int` to `long` , `participant_id` from `int` to `long`
* `encryptedChatRequested` : id `62718a82` → `48f1d94c` , `admin_id` from `int` to `long` , `participant_id` from `int` to `long`
* `encryptedChatWaiting` : id `3bf703dc` → `66b25953` , `admin_id` from `int` to `long` , `participant_id` from `int` to `long`
* `highScore` : id `58fffcd0` → `73a379eb` , `user_id` from `int` to `long`
* `importedContact` : id `d0028438` → `c13e3c50` , `user_id` from `int` to `long`
* `inputChannel` : id `afeb712e` → `f35aec28` , `channel_id` from `int` to `long`
* `inputChannelFromMessage` : id `2a286531` → `5b934f9d` , `channel_id` from `int` to `long`
* `inputPeerChannel` : id `20adaef8` → `27bcbbfc` , `channel_id` from `int` to `long`
* `inputPeerChannelFromMessage` : id `9c95f7bb` → `bd2a0840` , `channel_id` from `int` to `long`
* `inputPeerChat` : id `179be863` → `35a95cb9` , `chat_id` from `int` to `long`
* `inputPeerUser` : id `7b8e7de6` → `dde8a54c` , `user_id` from `int` to `long`
* `inputPeerUserFromMessage` : id `17bae2e6` → `a87b0a1c` , `user_id` from `int` to `long`
* `inputPrivacyValueAllowChatParticipants` : id `4c81c1ba` → `840649cf` , `chats` from `Vector<int>` to `Vector<long>`
* `inputPrivacyValueDisallowChatParticipants` : id `d82363af` → `e94f0f86` , `chats` from `Vector<int>` to `Vector<long>`
* `inputThemeSettings` : id `ff38f912` → `8fde504f` , added `outbox_accent_color:flags.3?int`
* `inputUser` : id `d8292816` → `f21158c6` , `user_id` from `int` to `long`
* `inputUserFromMessage` : id `2d117597` → `1da448e2` , `user_id` from `int` to `long`
* `message` : id `bce383d2` → `85d6cbe2` , `via_bot_id` from `flags.11?int` to `flags.11?long`
* `messageActionChannelMigrateFrom` : id `b055eaee` → `ea3948e9` , `chat_id` from `int` to `long`
* `messageActionChatAddUser` : id `488a7337` → `15cefd00` , `users` from `Vector<int>` to `Vector<long>`
* `messageActionChatCreate` : id `a6638b9a` → `bd47cbad` , `users` from `Vector<int>` to `Vector<long>`
* `messageActionChatDeleteUser` : id `b2ae9b0c` → `a43f30cc` , `user_id` from `int` to `long`
* `messageActionChatJoinedByLink` : id `f89cf5e8` → `031224c3` , `inviter_id` from `int` to `long`
* `messageActionChatMigrateTo` : id `51bdb021` → `e1037f92` , `channel_id` from `int` to `long`
* `messageActionInviteToGroupCall` : id `76b9f11a` → `502f92f7` , `users` from `Vector<int>` to `Vector<long>`
* `messageEntityMentionName` : id `352dca58` → `dc7b1140` , `user_id` from `int` to `long`
* `messageMediaContact` : id `cbf24940` → `70322949` , `user_id` from `int` to `long`
* `messageReplies` : id `4128faac` → `83d60fc2` , `channel_id` from `flags.0?int` to `flags.0?long`
* `messageUserVote` : id `a28e5559` → `34d247b4` , `user_id` from `int` to `long`
* `messageUserVoteInputOption` : id `36377430` → `3ca5b0ec` , `user_id` from `int` to `long`
* `messageUserVoteMultiple` : id `0e8fe0de` → `8a65e557` , `user_id` from `int` to `long`
* `messages.allStickers` : id `edfd405f` → `cdbbcebb` , `hash` from `int` to `long`
* `messages.favedStickers` : id `f37f2f16` → `2cb51097` , `hash` from `int` to `long`
* `messages.featuredStickers` : id `b6abc341` → `84c02310` , `hash` from `int` to `long`
* `messages.foundStickerSets` : id `5108d648` → `8af09dd2` , `hash` from `int` to `long`
* `messages.recentStickers` : id `22f3afb3` → `88d37c56` , `hash` from `int` to `long`
* `messages.savedGifs` : id `2e0709a5` → `84a02a0d` , `hash` from `int` to `long`
* `messages.stickers` : id `e4599bbd` → `30a6ec7e` , `hash` from `int` to `long`
* `payments.paymentForm` : id `8d0b2415` → `1694761b` , `bot_id` from `int` to `long` , `provider_id` from `int` to `long`
* `payments.paymentReceipt` : id `10b555d0` → `70c4fe03` , `bot_id` from `int` to `long` , `provider_id` from `int` to `long`
* `peerChannel` : id `bddde532` → `a2a5371e` , `channel_id` from `int` to `long`
* `peerChat` : id `bad0e5bb` → `36c6019a` , `chat_id` from `int` to `long`
* `peerUser` : id `9db1bc6d` → `59511722` , `user_id` from `int` to `long`
* `phoneCall` : id `8742ae7f` → `967f7c67` , `admin_id` from `int` to `long` , `participant_id` from `int` to `long`
* `phoneCallAccepted` : id `997c454a` → `3660c311` , `admin_id` from `int` to `long` , `participant_id` from `int` to `long`
* `phoneCallRequested` : id `87eabb53` → `14b0ed0c` , `admin_id` from `int` to `long` , `participant_id` from `int` to `long`
* `phoneCallWaiting` : id `1b8f4ad1` → `c5226f17` , `admin_id` from `int` to `long` , `participant_id` from `int` to `long`
* `pollResults` : id `badcc1a3` → `dcb82ea3` , `recent_voters` from `flags.3?Vector<int>` to `flags.3?Vector<long>`
* `privacyValueAllowChatParticipants` : id `18be796b` → `6b134e8e` , `chats` from `Vector<int>` to `Vector<long>`
* `privacyValueAllowUsers` : id `4d5bbe0c` → `b8905fb2` , `users` from `Vector<int>` to `Vector<long>`
* `privacyValueDisallowChatParticipants` : id `acae0690` → `41c87565` , `chats` from `Vector<int>` to `Vector<long>`
* `privacyValueDisallowUsers` : id `0c7f49b7` → `e4621141` , `users` from `Vector<int>` to `Vector<long>`
* `recentMeUrlChat` : id `a01b22f9` → `b2da71d2` , `chat_id` from `int` to `long`
* `recentMeUrlUser` : id `8dbc3336` → `b92c09e2` , `user_id` from `int` to `long`
* `sponsoredMessage` : id `f671f0d1` → `2a3c381f` , added `start_param:flags.0?string` , removed `peer_id:Peer` , removed `media:flags.0?MessageMedia`
* `statsGroupTopAdmin` : id `6014f412` → `d7584c87` , `user_id` from `int` to `long`
* `statsGroupTopInviter` : id `31962a4c` → `535f779d` , `user_id` from `int` to `long`
* `statsGroupTopPoster` : id `18f3d0f7` → `9d04af9b` , `user_id` from `int` to `long`
* `themeSettings` : id `8db4e76c` → `fa58b6d4` , added `outbox_accent_color:flags.3?int`
* `updateBotCallbackQuery` : id `e73547e1` → `b9cfc48d` , `user_id` from `int` to `long`
* `updateBotCommands` : id `cf7e0873` → `4d712f2e` , `bot_id` from `int` to `long`
* `updateBotInlineQuery` : id `3f2038db` → `496f379c` , `user_id` from `int` to `long`
* `updateBotInlineSend` : id `0e48f964` → `12f12a07` , `user_id` from `int` to `long`
* `updateBotPrecheckoutQuery` : id `5d2f3aa9` → `8caa9a96` , `user_id` from `int` to `long`
* `updateBotShippingQuery` : id `e0cdc940` → `b5aefd7d` , `user_id` from `int` to `long`
* `updateBotStopped` : id `07f9488a` → `c4870a49` , `user_id` from `int` to `long`
* `updateChannel` : id `b6d45656` → `635b4c09` , `channel_id` from `int` to `long`
* `updateChannelAvailableMessages` : id `70db6837` → `b23fc698` , `channel_id` from `int` to `long`
* `updateChannelMessageForwards` : id `6e8a84df` → `d29a27f4` , `channel_id` from `int` to `long`
* `updateChannelMessageViews` : id `98a12b4b` → `f226ac08` , `channel_id` from `int` to `long`
* `updateChannelParticipant` : id `7fecb1ec` → `985d3abb` , `channel_id` from `int` to `long` , `actor_id` from `int` to `long` , `user_id` from `int` to `long`
* `updateChannelReadMessagesContents` : id `89893b45` → `44bdd535` , `channel_id` from `int` to `long`
* `updateChannelTooLong` : id `eb0467fb` → `108d941f` , `channel_id` from `int` to `long`
* `updateChannelUserTyping` : id `6b171718` → `8c88c923` , `channel_id` from `int` to `long`
* `updateChannelWebPage` : id `40771900` → `2f2ba99f` , `channel_id` from `int` to `long`
* `updateChat` : id `1330a196` → `f89a6a4e` , `chat_id` from `int` to `long`
* `updateChatParticipant` : id `f3b3781f` → `d087663a` , `chat_id` from `int` to `long` , `actor_id` from `int` to `long` , `user_id` from `int` to `long`
* `updateChatParticipantAdd` : id `ea4b0e5c` → `3dda5451` , `chat_id` from `int` to `long` , `user_id` from `int` to `long` , `inviter_id` from `int` to `long`
* `updateChatParticipantAdmin` : id `b6901959` → `d7ca61a2` , `chat_id` from `int` to `long` , `user_id` from `int` to `long`
* `updateChatParticipantDelete` : id `6e5f8c22` → `e32f3d77` , `chat_id` from `int` to `long` , `user_id` from `int` to `long`
* `updateChatUserTyping` : id `86cadb6c` → `83487af0` , `chat_id` from `int` to `long`
* `updateDeleteChannelMessages` : id `c37521c9` → `c32d5b12` , `channel_id` from `int` to `long`
* `updateGroupCall` : id `a45eb99b` → `14b24500` , `chat_id` from `int` to `long`
* `updateInlineBotCallbackQuery` : id `f9d27a5a` → `691e9052` , `user_id` from `int` to `long`
* `updateMessagePollVote` : id `37f69f0b` → `106395c9` , `user_id` from `int` to `long`
* `updatePinnedChannelMessages` : id `8588878b` → `5bb98608` , `channel_id` from `int` to `long`
* `updateReadChannelDiscussionInbox` : id `1cc7de54` → `d6b19546` , `channel_id` from `int` to `long` , `broadcast_id` from `flags.0?int` to `flags.0?long`
* `updateReadChannelDiscussionOutbox` : id `4638a26c` → `695c9e7c` , `channel_id` from `int` to `long`
* `updateReadChannelInbox` : id `330b5424` → `922e6e10` , `channel_id` from `int` to `long`
* `updateReadChannelOutbox` : id `25d6c9c7` → `b75f99a9` , `channel_id` from `int` to `long`
* `updateShortChatMessage` : id `1157b858` → `4d6deea5` , `from_id` from `int` to `long` , `chat_id` from `int` to `long` , `via_bot_id` from `flags.11?int` to `flags.11?long`
* `updateShortMessage` : id `faeff833` → `313bc7f8` , `user_id` from `int` to `long` , `via_bot_id` from `flags.11?int` to `flags.11?long`
* `updateUserName` : id `a7332b73` → `c3f202e0` , `user_id` from `int` to `long`
* `updateUserPhone` : id `12b9417b` → `05492a13` , `user_id` from `int` to `long`
* `updateUserPhoto` : id `95313b0c` → `f227868c` , `user_id` from `int` to `long`
* `updateUserStatus` : id `1bfbd823` → `e5bdf8de` , `user_id` from `int` to `long`
* `updateUserTyping` : id `5c486927` → `c01e857f` , `user_id` from `int` to `long`
* `user` : id `938458c1` → `3ff6ecb0` , `id` from `int` to `long`
* `userEmpty` : id `200250ba` → `d3bc4b7a` , `id` from `int` to `long`
* `webAuthorization` : id `cac943f2` → `a6f8f452` , `bot_id` from `int` to `long`

**Added methods** : `messages.getMessageReadParticipants`

**Changed methods**

* `account.acceptAuthorization` : id `e7027c94` → `f3ed4c73` , `bot_id` from `int` to `long`
* `account.getAuthorizationForm` : id `b86ba8e1` → `a929597a` , `bot_id` from `int` to `long`
* `account.getThemes` : id `285946f8` → `7206e458` , `hash` from `int` to `long`
* `account.getWallPapers` : id `aabb1763` → `07967d36` , `hash` from `int` to `long`
* `account.registerDevice` : id `68976c6f` → `ec86017a` , `other_uids` from `Vector<int>` to `Vector<long>`
* `account.unregisterDevice` : id `3076c4bf` → `6a0d3206` , `other_uids` from `Vector<int>` to `Vector<long>`
* `auth.exportLoginToken` : id `b1b41517` → `b7e085fe` , `except_ids` from `Vector<int>` to `Vector<long>`
* `auth.importAuthorization` : id `e3ef9613` → `a57a7dad` , `id` from `int` to `long`
* `channels.getParticipants` : id `123e05e9` → `77ced9d0` , `hash` from `int` to `long`
* `contacts.getContactIDs` : id `2caa4a42` → `7adc669d` , `hash` from `int` to `long`
* `contacts.getContacts` : id `c023849f` → `5dd69e12` , `hash` from `int` to `long`
* `contacts.getTopPeers` : id `d4982db5` → `973478b6` , `hash` from `int` to `long`
* `messages.addChatUser` : id `f9a0aa09` → `f24753e3` , `chat_id` from `int` to `long`
* `messages.deleteChat` : id `83247d11` → `5bd0ee50` , `chat_id` from `int` to `long`
* `messages.deleteChatUser` : id `c534459a` → `a2185cab` , `chat_id` from `int` to `long`
* `messages.editChatAdmin` : id `a9e69f2e` → `a85bd1c2` , `chat_id` from `int` to `long`
* `messages.editChatPhoto` : id `ca4c79d8` → `35ddd674` , `chat_id` from `int` to `long`
* `messages.editChatTitle` : id `dc452855` → `73783ffd` , `chat_id` from `int` to `long`
* `messages.getAllChats` : id `eba80ff0` → `875f74be` , `except_ids` from `Vector<int>` to `Vector<long>`
* `messages.getAllStickers` : id `1c9618b1` → `b8a0a1a8` , `hash` from `int` to `long`
* `messages.getChats` : id `3c6aa187` → `49e9528f` , `id` from `Vector<int>` to `Vector<long>`
* `messages.getCommonChats` : id `0d0a48c4` → `e40ca104` , `max_id` from `int` to `long`
* `messages.getDialogs` : id `a0ee3b73` → `a0f4cb4f` , `hash` from `int` to `long`
* `messages.getFavedStickers` : id `21ce0b0e` → `04f1aaa9` , `hash` from `int` to `long`
* `messages.getFeaturedStickers` : id `2dacca4f` → `64780b14` , `hash` from `int` to `long`
* `messages.getFullChat` : id `3b831c66` → `aeb00b34` , `chat_id` from `int` to `long`
* `messages.getHistory` : id `dcbb8260` → `4423e6c5` , `hash` from `int` to `long`
* `messages.getMaskStickers` : id `65b8c79f` → `640f82b8` , `hash` from `int` to `long`
* `messages.getOldFeaturedStickers` : id `5fe7025b` → `7ed094a1` , `hash` from `int` to `long`
* `messages.getRecentLocations` : id `bbc45b09` → `702a40e0` , `hash` from `int` to `long`
* `messages.getRecentStickers` : id `5ea192c9` → `9da9403b` , `hash` from `int` to `long`
* `messages.getReplies` : id `24b581ba` → `22ddd30c` , `hash` from `int` to `long`
* `messages.getSavedGifs` : id `83bf3d52` → `5cf09635` , `hash` from `int` to `long`
* `messages.getScheduledHistory` : id `e2c2685b` → `f516760b` , `hash` from `int` to `long`
* `messages.getStickers` : id `043d4f2c` → `d5a5d3a1` , `hash` from `int` to `long`
* `messages.migrateChat` : id `15a3b8e3` → `a2875319` , `chat_id` from `int` to `long`
* `messages.search` : id `0c352eec` → `a0fda762` , `hash` from `int` to `long`
* `messages.searchStickerSets` : id `c2b7d08b` → `35705b8a` , `hash` from `int` to `long`

## Layer 132

2021-08-30 , [telegramdesktop/tdesktop@0cfede98](https://raw.githubusercontent.com/telegramdesktop/tdesktop/0cfede984cb33c3d2605b9fb81dcbef0db9034df/Telegram/Resources/tl/api.tl) , compared with layer 131

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 7 | 0 | 9 |
| Methods | 4 | 0 | 3 |
| Types | 4 | 0 |  |

**Added constructors** : `account.chatThemes` , `account.chatThemesNotModified` , `chatTheme` , `messageActionSetChatTheme` , `messages.sponsoredMessages` , `sendMessageChooseStickerAction` , `sponsoredMessage`

**Changed constructors**

* `channelFull` : id `548c3f93` → `2f532f3c` , added `theme_emoticon:flags.27?string`
* `chatFull` : id `8a1e2983` → `49a0a5d9` , added `theme_emoticon:flags.16?string`
* `groupCall` : added `record_video_active:flags.11?true`
* `inputGroupCallStream` : id `bba51639` → `0598a92a` , added `flags:#` , added `video_channel:flags.0?int` , added `video_quality:flags.0?int`
* `inputThemeSettings` : id `bd507cd1` → `ff38f912` , added `message_colors_animated:flags.2?true` , added `message_colors:flags.0?Vector<int>` , removed `message_top_color:flags.0?int` , removed `message_bottom_color:flags.0?int`
* `messages.discussionMessage` : id `f5dd8f9d` → `a6341782` , added `unread_count:int`
* `theme` : id `028f1114` → `e802b8dc` , added `for_chat:flags.5?true` , `installs_count` from `int` to `flags.4?int`
* `themeSettings` : id `9c14984a` → `8db4e76c` , added `message_colors_animated:flags.2?true` , added `message_colors:flags.0?Vector<int>` , removed `message_top_color:flags.0?int` , removed `message_bottom_color:flags.0?int`
* `userFull` : id `139a9a77` → `d697ff05` , added `theme_emoticon:flags.15?string`

**Added methods** : `account.getChatThemes` , `channels.getSponsoredMessages` , `channels.viewSponsoredMessage` , `messages.setChatTheme`

**Changed methods**

* `messages.forwardMessages` : added `drop_author:flags.11?true` , added `drop_media_captions:flags.12?true`
* `phone.getGroupCall` : id `0c7cb017` → `041845db` , added `limit:int`
* `phone.toggleGroupCallRecord` : id `c02a66d7` → `f128c708` , added `video:flags.2?true` , added `video_portrait:flags.2?Bool`

**Added types** : `ChatTheme` , `SponsoredMessage` , `account.ChatThemes` , `messages.SponsoredMessages`

## Layer 131

2021-07-13 , [telegramdesktop/tdesktop@5e2cdde2](https://raw.githubusercontent.com/telegramdesktop/tdesktop/5e2cdde2c8cd377063d051a24f5be649e4343b16/Telegram/Resources/tl/api.tl) , compared with layer 130

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 4 | 0 | 3 |
| Methods | 3 | 0 | 1 |
| Types | 1 | 0 |  |

**Added constructors** : `account.resetPasswordFailedWait` , `account.resetPasswordOk` , `account.resetPasswordRequestedWait` , `updateBotCommands`

**Changed constructors**

* `account.password` : id `ad2641f8` → `185b184f` , added `pending_reset_date:flags.5?int`
* `groupCall` : id `653dbaad` → `d597650c` , added `unmuted_video_count:flags.10?int` , added `unmuted_video_limit:int`
* `groupCallParticipantVideo` : id `78e41663` → `67753ac8` , added `audio_source:flags.1?int`

**Added methods** : `account.declinePasswordReset` , `account.resetPassword` , `auth.checkRecoveryPassword`

**Changed methods**

* `auth.recoverPassword` : id `4ea56e92` → `37096c70` , added `flags:#` , added `new_settings:flags.0?account.PasswordInputSettings`

**Added types** : `account.ResetPasswordResult`

## Layer 130

2021-07-05 , [telegramdesktop/tdesktop@7f00065b](https://raw.githubusercontent.com/telegramdesktop/tdesktop/7f00065bd84cbc61571e218e45dd2a4c834105ef/Telegram/Resources/tl/api.tl) , compared with layer 129

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 8 | 0 | 2 |
| Methods | 4 | 0 | 2 |
| Types | 2 | 0 |  |

**Added constructors** : `botCommandScopeChatAdmins` , `botCommandScopeChats` , `botCommandScopeDefault` , `botCommandScopePeer` , `botCommandScopePeerAdmins` , `botCommandScopePeerUser` , `botCommandScopeUsers` , `stickers.suggestedShortName`

**Changed constructors**

* `replyKeyboardForceReply` : id `f4108aa0` → `86b40b08` , added `placeholder:flags.3?string`
* `replyKeyboardMarkup` : id `3502758c` → `85dd99d1` , added `placeholder:flags.3?string`

**Added methods** : `bots.getBotCommands` , `bots.resetBotCommands` , `stickers.checkShortName` , `stickers.suggestShortName`

**Changed methods**

* `bots.setBotCommands` : id `805d46f6` → `0517165a` , added `scope:BotCommandScope` , added `lang_code:string`
* `stickers.createStickerSet` : id `f1036780` → `9021ab67` , added `software:flags.3?string`

**Added types** : `BotCommandScope` , `stickers.SuggestedShortName`

## Layer 129

2021-06-09 , [telegramdesktop/tdesktop@70f0cce3](https://raw.githubusercontent.com/telegramdesktop/tdesktop/70f0cce34035f4469420baba394bc72358debfc8/Telegram/Resources/tl/api.tl) , compared with layer 128

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 3 | 0 | 7 |
| Methods | 2 | 0 | 3 |
| Types | 2 | 0 |  |

**Added constructors** : `groupCallParticipantVideo` , `groupCallParticipantVideoSourceGroup` , `updateGroupCallConnection`

**Changed constructors**

* `groupCall` : id `c95c6654` → `653dbaad` , added `can_start_video:flags.9?true` , removed `params:flags.0?DataJSON`
* `groupCallParticipant` : id `b96b25ee` → `eba636fe` , added `video_joined:flags.15?true` , added `video:flags.6?GroupCallParticipantVideo` , added `presentation:flags.14?GroupCallParticipantVideo` , removed `video_muted:flags.14?true` , removed `params:flags.6?DataJSON`
* `help.appUpdate` : id `1da7158f` → `ccbbce30` , added `sticker:flags.3?Document`
* `inputWallPaperNoFile` : id `8427bbac` → `967a462e` , added `id:long`
* `updateMessagePollVote` : id `42f88f2c` → `37f69f0b` , added `qts:int`
* `wallPaperNoFile` : id `8af40b25` → `e0804116` , added `id:long`
* `wallPaperSettings` : id `05086cf8` → `1dc1bca4` , added `third_background_color:flags.5?int` , added `fourth_background_color:flags.6?int`

**Added methods** : `phone.joinGroupCallPresentation` , `phone.leaveGroupCallPresentation`

**Changed methods**

* `phone.checkGroupCall` : id `b74a7bea` → `b59cf977` , added `sources:Vector<int>` , removed `source:int` , result from `Bool` to `Vector<int>`
* `phone.editGroupCallParticipant` : id `aec610e4` → `a5273abf` , added `video_stopped:flags.3?Bool` , added `video_paused:flags.4?Bool` , added `presentation_paused:flags.5?Bool` , removed `video_muted:flags.3?Bool`
* `phone.joinGroupCall` : added `video_stopped:flags.2?true` , removed `video_muted:flags.2?true`

**Added types** : `GroupCallParticipantVideo` , `GroupCallParticipantVideoSourceGroup`

## Layer 128

2021-05-24 , [telegramdesktop/tdesktop@b7f6fc9a](https://raw.githubusercontent.com/telegramdesktop/tdesktop/b7f6fc9a2da200780a337b8a0ddcf76ef5ea7409/Telegram/Resources/tl/api.tl) , compared with layer 127

The two layers come from different sources ( tdlib/td and telegramdesktop/tdesktop ) , only their API declarations are compared and a few of the differences can be specific to the client and not to the layer

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 1 | 9 |
| Methods | 0 | 0 | 2 |
| Types | 1 | 1 |  |

**Added constructors** : `null`

**Removed constructors** : `fileLocationToBeDeprecated`

**Changed constructors**

* `chatPhoto` : id `4790ee05` → `1c6e1c11` , added `photo_id:long` , removed `photo_small:FileLocation` , removed `photo_big:FileLocation`
* `groupCallParticipant` : added `video_muted:flags.14?true`
* `inputPeerPhotoFileLocation` : id `27d69997` → `37257e99` , added `photo_id:long` , removed `volume_id:long` , removed `local_id:int`
* `inputStickerSetThumb` : id `0dbaeae9` → `9d84f3db` , added `thumb_version:int` , removed `volume_id:long` , removed `local_id:int`
* `photoCachedSize` : id `e9a734fa` → `021e1ad6` , removed `location:FileLocation`
* `photoSize` : id `77bfb61b` → `75c78e60` , removed `location:FileLocation`
* `photoSizeProgressive` : id `5aa86a51` → `fa3efb95` , removed `location:FileLocation`
* `userProfilePhoto` : id `cc656077` → `82d1f706` , removed `photo_small:FileLocation` , removed `photo_big:FileLocation`
* `videoSize` : id `e831c556` → `de33b094` , removed `location:FileLocation`

**Changed methods**

* `phone.editGroupCallParticipant` : id `d975eb80` → `aec610e4` , added `video_muted:flags.3?Bool` , `muted` from `flags.0?true` to `flags.0?Bool` , parameters reordered
* `phone.joinGroupCall` : added `video_muted:flags.2?true`

**Added types** : `Null`

**Removed types** : `FileLocation`

## Layer 127

2021-03-26 , [tdlib/td@26dc0ad9](https://raw.githubusercontent.com/tdlib/td/26dc0ad9300a0fc30197d1d88e91f5e4e0cc128c/td/generate/scheme/telegram_api.tl) , compared with layer 126

The two layers come from different sources ( telegramdesktop/tdesktop and tdlib/td ) , only their API declarations are compared and a few of the differences can be specific to the client and not to the layer

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 3 | 1 | 9 |
| Methods | 3 | 0 | 5 |
| Types | 0 | 1 |  |

**Added constructors** : `botInlineMessageMediaInvoice` , `inputBotInlineMessageMediaInvoice` , `messageActionGroupCallScheduled`

**Removed constructors** : `null`

**Changed constructors**

* `chatPhoto` : id `d20b9f3c` → `4790ee05` , added `stripped_thumb:flags.1?bytes`
* `groupCall` : id `c0c2052e` → `c95c6654` , added `schedule_start_subscribed:flags.8?true` , added `schedule_date:flags.7?int`
* `groupCallParticipant` : id `19adba89` → `b96b25ee` , added `params:flags.6?DataJSON`
* `inputMediaInvoice` : id `f4e096c3` → `d9799874` , `start_param` from `string` to `flags.1?string`
* `invoice` : id `c30aa358` → `0cd886e0` , added `max_tip_amount:flags.8?long` , added `suggested_tip_amounts:flags.8?Vector<long>`
* `payments.paymentForm` : id `3f56aea3` → `8d0b2415` , added `form_id:long`
* `payments.paymentReceipt` : id `500911e1` → `10b555d0` , added `title:string` , added `description:string` , added `photo:flags.2?WebDocument` , added `tip_amount:flags.3?long` , parameters reordered
* `stickerSet` : id `40e237a8` → `d7df217a` , added `thumb_version:flags.4?int`
* `userProfilePhoto` : id `69d3ab26` → `cc656077` , added `stripped_thumb:flags.1?bytes`

**Added methods** : `phone.saveDefaultGroupCallJoinAs` , `phone.startScheduledGroupCall` , `phone.toggleGroupCallStartSubscription`

**Changed methods**

* `payments.getPaymentForm` : id `99f09745` → `8a333c8d` , added `flags:#` , added `peer:InputPeer` , added `theme_params:flags.0?DataJSON`
* `payments.getPaymentReceipt` : id `a092a980` → `2478d1cc` , added `peer:InputPeer`
* `payments.sendPaymentForm` : id `2b8879b3` → `30c3bc9d` , added `form_id:long` , added `peer:InputPeer` , added `tip_amount:flags.2?long`
* `payments.validateRequestedInfo` : id `770a8e74` → `db103170` , added `peer:InputPeer`
* `phone.createGroupCall` : id `bd3dabe0` → `48cdc6d8` , added `flags:#` , added `title:flags.0?string` , added `schedule_date:flags.1?int`

**Removed types** : `Null`

## Layer 126

2021-03-20 , [telegramdesktop/tdesktop@a82d1e86](https://raw.githubusercontent.com/telegramdesktop/tdesktop/a82d1e863e41d169d2981f6856a01ec595928730/Telegram/Resources/tl/api.tl) , compared with layer 125

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 0 | 4 |
| Methods | 0 | 0 | 2 |
| Types | 0 | 0 |  |

**Changed constructors**

* `channelParticipantBanned` : id `1c0facaf` → `50a1dfd6` , added `peer:Peer` , removed `user_id:int`
* `channelParticipantLeft` : id `c3c6796b` → `1b03f006` , added `peer:Peer` , removed `user_id:int`
* `channels.channelParticipant` : id `d0d9b163` → `dfb80317` , added `chats:Vector<Chat>`
* `channels.channelParticipants` : id `f56ee2a8` → `9ab0feaf` , added `chats:Vector<Chat>`

**Changed methods**

* `channels.editBanned` : id `72796912` → `96e6cd81` , added `participant:InputPeer` , removed `user_id:InputUser`
* `channels.getParticipant` : id `546dd7a6` → `a0ab6cc6` , added `participant:InputPeer` , removed `user_id:InputUser`

## Layer 125

2021-03-17 , [telegramdesktop/tdesktop@0684db9b](https://raw.githubusercontent.com/telegramdesktop/tdesktop/0684db9bd8a0cf4df28da4ff462b03cf99464d64/Telegram/Resources/tl/api.tl) , compared with layer 124

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 4 | 0 | 11 |
| Methods | 7 | 1 | 5 |
| Types | 3 | 0 |  |

**Added constructors** : `inputGroupCallStream` , `messages.checkedHistoryImportPeer` , `phone.exportedGroupCallInvite` , `phone.joinAsPeers`

**Changed constructors**

* `channelFull` : id `2548c037` → `548c3f93` , added `groupcall_default_join_as:flags.26?Peer`
* `chatFull` : id `f06c4018` → `8a1e2983` , added `groupcall_default_join_as:flags.15?Peer`
* `groupCall` : id `55903081` → `c0c2052e` , added `join_date_asc:flags.6?true` , added `title:flags.3?string` , added `stream_dc_id:flags.4?int` , added `record_start_date:flags.5?int`
* `groupCallParticipant` : id `64c62a15` → `19adba89` , added `self:flags.12?true` , added `peer:Peer` , added `about:flags.11?string` , added `raise_hand_rating:flags.13?long` , removed `user_id:int`
* `phone.groupCall` : id `66ab0bfc` → `9e727aad` , added `chats:Vector<Chat>`
* `phone.groupParticipants` : id `9cfeb92d` → `f47751b6` , added `chats:Vector<Chat>`
* `updateBotStopped` : id `30ec6ebc` → `07f9488a` , added `date:int`
* `updateChannelParticipant` : id `65d2b464` → `7fecb1ec` , added `actor_id:int` , added `invite:flags.2?ExportedChatInvite`
* `updateChannelUserTyping` : id `ff2abe9f` → `6b171718` , added `from_id:Peer` , removed `user_id:int`
* `updateChatParticipant` : id `609a6ed4` → `f3b3781f` , added `actor_id:int` , added `invite:flags.2?ExportedChatInvite`
* `updateChatUserTyping` : id `9a65ea1f` → `86cadb6c` , added `from_id:Peer` , removed `user_id:int`

**Added methods** : `messages.checkHistoryImportPeer` , `messages.getExportedChatInvite` , `phone.editGroupCallParticipant` , `phone.editGroupCallTitle` , `phone.exportGroupCallInvite` , `phone.getGroupCallJoinAs` , `phone.toggleGroupCallRecord`

**Removed methods** : `phone.editGroupCallMember`

**Changed methods**

* `messages.acceptUrlAuth` : id `f729ea98` → `b12c7125` , added `url:flags.2?string` , `peer` from `InputPeer` to `flags.1?InputPeer` , `msg_id` from `int` to `flags.1?int` , `button_id` from `int` to `flags.1?int`
* `messages.requestUrlAuth` : id `e33f5613` → `198fb446` , added `flags:#` , added `url:flags.2?string` , `peer` from `InputPeer` to `flags.1?InputPeer` , `msg_id` from `int` to `flags.1?int` , `button_id` from `int` to `flags.1?int`
* `phone.getGroupParticipants` : id `c9f1d285` → `c558d8ab` , `ids` from `Vector<int>` to `Vector<InputPeer>`
* `phone.joinGroupCall` : id `5f9c8e62` → `b132ff7b` , added `join_as:InputPeer` , added `invite_hash:flags.1?string`
* `phone.toggleGroupCallSettings` : added `reset_invite_hash:flags.1?true`

**Added types** : `messages.CheckedHistoryImportPeer` , `phone.ExportedGroupCallInvite` , `phone.JoinAsPeers`

## Layer 124

2021-02-22 , [telegramdesktop/tdesktop@0a678ae8](https://raw.githubusercontent.com/telegramdesktop/tdesktop/0a678ae8bdf512038e2bc1293ed66462c3ea30b8/Telegram/Resources/tl/api.tl) , compared with layer 123

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 17 | 0 | 12 |
| Methods | 9 | 0 | 4 |
| Types | 6 | 0 |  |

**Added constructors** : `channelAdminLogEventActionChangeHistoryTTL` , `channelAdminLogEventActionExportedInviteDelete` , `channelAdminLogEventActionExportedInviteEdit` , `channelAdminLogEventActionExportedInviteRevoke` , `channelAdminLogEventActionParticipantJoinByInvite` , `channelAdminLogEventActionParticipantVolume` , `chatAdminWithInvites` , `chatInviteImporter` , `messageActionSetMessagesTTL` , `messages.chatAdminsWithInvites` , `messages.chatInviteImporters` , `messages.exportedChatInvite` , `messages.exportedChatInviteReplaced` , `messages.exportedChatInvites` , `updateBotStopped` , `updateChatParticipant` , `updatePeerHistoryTTL`

**Changed constructors**

* `channel` : added `gigagroup:flags.26?true`
* `channelAdminLogEventsFilter` : added `invites:flags.15?true`
* `channelFull` : id `7a7de4f7` → `2548c037` , added `ttl_period:flags.24?int` , added `pending_suggestions:flags.25?Vector<string>`
* `chatAdminRights` : added `other:flags.12?true`
* `chatFull` : id `f3474af6` → `f06c4018` , added `ttl_period:flags.14?int`
* `inputReportReasonOther` : id `e1746d0a` → `c1e4a2b1` , removed `text:string`
* `message` : id `58ae39c9` → `bce383d2` , added `ttl_period:flags.25?int`
* `messageService` : id `286fa604` → `2b085862` , added `ttl_period:flags.25?int`
* `updateShortChatMessage` : id `402d5dbb` → `1157b858` , added `ttl_period:flags.25?int`
* `updateShortMessage` : id `2296d2c8` → `faeff833` , added `ttl_period:flags.25?int`
* `updateShortSentMessage` : id `11f1331c` → `9015e101` , added `ttl_period:flags.25?int`
* `userFull` : id `edf17c12` → `139a9a77` , added `ttl_period:flags.14?int`

**Added methods** : `account.reportProfilePhoto` , `channels.convertToGigagroup` , `messages.deleteExportedChatInvite` , `messages.deleteRevokedExportedChatInvites` , `messages.editExportedChatInvite` , `messages.getAdminsWithInvites` , `messages.getChatInviteImporters` , `messages.getExportedChatInvites` , `messages.setHistoryTTL`

**Changed methods**

* `account.reportPeer` : id `ae189d5f` → `c5ba3d86` , added `message:string`
* `help.dismissSuggestion` : id `077fa99f` → `f50dbaa1` , added `peer:InputPeer`
* `messages.exportChatInvite` : id `0df7534c` → `14b9bcd7` , added `flags:#` , added `legacy_revoke_permanent:flags.2?true` , added `expire_date:flags.0?int` , added `usage_limit:flags.1?int`
* `messages.report` : id `bd82b658` → `8953ab4e` , added `message:string`

**Added types** : `ChatAdminWithInvites` , `ChatInviteImporter` , `messages.ChatAdminsWithInvites` , `messages.ChatInviteImporters` , `messages.ExportedChatInvite` , `messages.ExportedChatInvites`

## Layer 123

2021-02-12 , [telegramdesktop/tdesktop@e85394b5](https://raw.githubusercontent.com/telegramdesktop/tdesktop/e85394b5209e0ebf281c43023d85a145f3b9beb2/Telegram/Resources/tl/api.tl) , compared with layer 122

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 6 | 2 | 10 |
| Methods | 6 | 0 | 4 |
| Types | 3 | 0 |  |

**Added constructors** : `inputPaymentCredentialsGooglePay` , `inputReportReasonFake` , `messages.affectedFoundMessages` , `messages.historyImport` , `messages.historyImportParsed` , `sendMessageHistoryImportAction`

**Removed constructors** : `chatInviteEmpty` , `inputPaymentCredentialsAndroidPay`

**Changed constructors**

* `channel` : added `fake:flags.25?true`
* `channelFull` : id `ef3a6acd` → `7a7de4f7` , `exported_invite` from `ExportedChatInvite` to `flags.23?ExportedChatInvite`
* `chatFull` : id `0dc8c181` → `f3474af6` , `exported_invite` from `ExportedChatInvite` to `flags.13?ExportedChatInvite`
* `chatInviteExported` : id `fc2e05bc` → `6e24fc9d` , added `flags:#` , added `revoked:flags.0?true` , added `permanent:flags.5?true` , added `admin_id:int` , added `date:int` , added `start_date:flags.4?int` , added `expire_date:flags.1?int` , added `usage_limit:flags.2?int` , added `usage:flags.3?int`
* `encryptedChatDiscarded` : id `13d6dd27` → `1e1c7c45` , added `flags:#` , added `history_deleted:flags.0?true`
* `groupCallParticipant` : id `56b087c9` → `64c62a15` , added `min:flags.8?true` , added `muted_by_you:flags.9?true` , added `volume_by_admin:flags.10?true` , added `volume:flags.7?int`
* `messageEmpty` : id `83e5de54` → `90a6ca84` , added `flags:#` , added `peer_id:flags.0?Peer`
* `messageFwdHeader` : added `imported:flags.7?true`
* `peerSettings` : added `invite_members:flags.8?true`
* `user` : added `fake:flags.26?true`

**Added methods** : `messages.checkHistoryImport` , `messages.deleteChat` , `messages.deletePhoneCallHistory` , `messages.initHistoryImport` , `messages.startHistoryImport` , `messages.uploadImportedMedia`

**Changed methods**

* `channels.createChannel` : added `for_import:flags.3?true`
* `messages.deleteChatUser` : id `e0611f16` → `c534459a` , added `flags:#` , added `revoke_history:flags.0?true`
* `messages.discardEncryption` : id `edd923c5` → `f393aea0` , added `flags:#` , added `delete_history:flags.0?true`
* `phone.editGroupCallMember` : id `63146ae4` → `a5e76cd8` , added `volume:flags.1?int`

**Added types** : `messages.AffectedFoundMessages` , `messages.HistoryImport` , `messages.HistoryImportParsed`

## Layer 122

2020-12-22 , [telegramdesktop/tdesktop@d16bc36b](https://raw.githubusercontent.com/telegramdesktop/tdesktop/d16bc36bae712091529645eb8efbeb60f05a4263/Telegram/Resources/tl/api.tl) , compared with layer 121

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 22 | 0 | 9 |
| Methods | 10 | 0 | 0 |
| Types | 6 | 0 |  |

**Added constructors** : `channelAdminLogEventActionDiscardGroupCall` , `channelAdminLogEventActionParticipantMute` , `channelAdminLogEventActionParticipantUnmute` , `channelAdminLogEventActionStartGroupCall` , `channelAdminLogEventActionToggleGroupCallSetting` , `groupCall` , `groupCallDiscarded` , `groupCallParticipant` , `inlineQueryPeerTypeBroadcast` , `inlineQueryPeerTypeChat` , `inlineQueryPeerTypeMegagroup` , `inlineQueryPeerTypePM` , `inlineQueryPeerTypeSameBotPM` , `inputGroupCall` , `messageActionGroupCall` , `messageActionInviteToGroupCall` , `phone.groupCall` , `phone.groupParticipants` , `speakingInGroupCallAction` , `updateChat` , `updateGroupCall` , `updateGroupCallParticipants`

**Changed constructors**

* `channel` : added `call_not_empty:flags.24?true`
* `channelAdminLogEventsFilter` : added `group_call:flags.14?true`
* `channelFull` : id `f0e6672a` → `ef3a6acd` , added `call:flags.21?InputGroupCall`
* `chat` : added `call_active:flags.23?true` , added `call_not_empty:flags.24?true`
* `chatAdminRights` : added `manage_call:flags.11?true`
* `chatFull` : id `1b7c9db3` → `0dc8c181` , added `call:flags.12?InputGroupCall`
* `inputMediaDocument` : id `23ab23d2` → `33473058` , added `query:flags.1?string`
* `stickerSet` : id `eeb46f27` → `40e237a8` , added `thumbs:flags.4?Vector<PhotoSize>` , removed `thumb:flags.4?PhotoSize`
* `updateBotInlineQuery` : id `54826690` → `3f2038db` , added `peer_type:flags.1?InlineQueryPeerType`

**Added methods** : `phone.checkGroupCall` , `phone.createGroupCall` , `phone.discardGroupCall` , `phone.editGroupCallMember` , `phone.getGroupCall` , `phone.getGroupParticipants` , `phone.inviteToGroupCall` , `phone.joinGroupCall` , `phone.leaveGroupCall` , `phone.toggleGroupCallSettings`

**Added types** : `GroupCall` , `GroupCallParticipant` , `InlineQueryPeerType` , `InputGroupCall` , `phone.GroupCall` , `phone.GroupParticipants`

## Layer 121

2020-12-01 , [telegramdesktop/tdesktop@62eaa3f2](https://raw.githubusercontent.com/telegramdesktop/tdesktop/62eaa3f22519f477e392a00f69eee90a861236c3/Telegram/Resources/tl/api.tl) , compared with layer 120

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 2 | 0 | 1 |
| Methods | 0 | 0 | 0 |
| Types | 0 | 0 |  |

**Added constructors** : `inputMessageCallbackQuery` , `photoPathSize`

**Changed constructors**

* `channel` : added `call_active:flags.23?true`

## Layer 120

2020-10-30 , [telegramdesktop/tdesktop@cc28ba42](https://raw.githubusercontent.com/telegramdesktop/tdesktop/cc28ba4284f3d508028b117bea8979ac7cb418c1/Telegram/Resources/tl/api.tl) , compared with layer 119

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 6 | 3 | 9 |
| Methods | 1 | 0 | 2 |
| Types | 0 | 0 |  |

**Added constructors** : `channelParticipantLeft` , `channelParticipantsMentions` , `inputMessagesFilterPinned` , `messageActionGeoProximityReached` , `updatePinnedChannelMessages` , `updatePinnedMessages`

**Removed constructors** : `updateChannelPinnedMessage` , `updateChatPinnedMessage` , `updateUserPinnedMessage`

**Changed constructors**

* `botInlineMessageMediaGeo` : id `b722de65` → `051846fd` , added `heading:flags.0?int` , added `proximity_notification_radius:flags.3?int` , `period` from `int` to `flags.1?int`
* `geoPoint` : id `0296f104` → `b2a2f663` , added `flags:#` , added `accuracy_radius:flags.0?int`
* `inputBotInlineMessageMediaGeo` : id `c1b15d65` → `96929a85` , added `heading:flags.0?int` , added `proximity_notification_radius:flags.3?int` , `period` from `int` to `flags.1?int`
* `inputGeoPoint` : id `f3b7acc9` → `48222faf` , added `flags:#` , added `accuracy_radius:flags.0?int`
* `inputMediaGeoLive` : id `ce4e82fd` → `971fa843` , added `heading:flags.2?int` , added `proximity_notification_radius:flags.3?int`
* `message` : added `pinned:flags.24?true`
* `messageMediaGeoLive` : id `7c3c2609` → `b940c666` , added `flags:#` , added `heading:flags.0?int` , added `proximity_notification_radius:flags.1?int`
* `messages.channelMessages` : id `99262e37` → `64479808` , added `offset_id_offset:flags.2?int`
* `messages.messagesSlice` : id `c8edce1e` → `3a54685e` , added `offset_id_offset:flags.2?int`

**Added methods** : `messages.unpinAllMessages`

**Changed methods**

* `messages.search` : id `4e17810b` → `0c352eec` , `from_id` from `flags.0?InputUser` to `flags.0?InputPeer`
* `messages.updatePinnedMessage` : added `unpin:flags.1?true` , added `pm_oneside:flags.2?true`

## Layer 119

2020-09-29 , [telegramdesktop/tdesktop@0fb42ed8](https://raw.githubusercontent.com/telegramdesktop/tdesktop/0fb42ed82af61c998a05e5c141b9b268498edbc4/Telegram/Resources/tl/api.tl) , compared with layer 118

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 13 | 2 | 10 |
| Methods | 6 | 0 | 8 |
| Types | 7 | 1 |  |

**Added constructors** : `messageReplies` , `messageReplyHeader` , `messageViews` , `messages.discussionMessage` , `messages.messageViews` , `peerBlocked` , `photoSizeProgressive` , `stats.messageStats` , `updateChannelMessageForwards` , `updateChannelUserTyping` , `updatePeerBlocked` , `updateReadChannelDiscussionInbox` , `updateReadChannelDiscussionOutbox`

**Removed constructors** : `contactBlocked` , `updateUserBlocked`

**Changed constructors**

* `channelFull` : added `blocked:flags.22?true`
* `channelParticipantCreator` : id `808d15a4` → `447dca4b` , added `admin_rights:ChatAdminRights`
* `chatAdminRights` : added `anonymous:flags.10?true`
* `contacts.blocked` : id `1c138d15` → `0ade1591` , added `chats:Vector<Chat>` , `blocked` from `Vector<ContactBlocked>` to `Vector<PeerBlocked>`
* `contacts.blockedSlice` : id `900802a1` → `e1664194` , added `chats:Vector<Chat>` , `blocked` from `Vector<ContactBlocked>` to `Vector<PeerBlocked>`
* `message` : id `452c0e65` → `58ae39c9` , added `peer_id:Peer` , added `reply_to:flags.3?MessageReplyHeader` , added `forwards:flags.10?int` , added `replies:flags.23?MessageReplies` , removed `to_id:Peer` , removed `reply_to_msg_id:flags.3?int` , `from_id` from `flags.8?int` to `flags.8?Peer`
* `messageFwdHeader` : id `353a686b` → `5f777dce` , removed `channel_id:flags.1?int` , `from_id` from `flags.0?int` to `flags.0?Peer`
* `messageService` : id `9e19a1f6` → `286fa604` , added `peer_id:Peer` , added `reply_to:flags.3?MessageReplyHeader` , removed `to_id:Peer` , removed `reply_to_msg_id:flags.3?int` , `from_id` from `flags.8?int` to `flags.8?Peer`
* `updateShortChatMessage` : id `16812688` → `402d5dbb` , added `reply_to:flags.3?MessageReplyHeader` , removed `reply_to_msg_id:flags.3?int`
* `updateShortMessage` : id `914fbf11` → `2296d2c8` , added `reply_to:flags.3?MessageReplyHeader` , removed `reply_to_msg_id:flags.3?int`

**Added methods** : `contacts.blockFromReplies` , `messages.getDiscussionMessage` , `messages.getReplies` , `messages.readDiscussion` , `stats.getMessagePublicForwards` , `stats.getMessageStats`

**Changed methods**

* `channels.exportMessageLink` : id `ceb77163` → `e63fadeb` , added `flags:#` , added `thread:flags.1?true` , `grouped` from `Bool` to `flags.0?true` , parameters reordered
* `contacts.block` : id `332b49fc` → `68cc1411` , `id` from `InputUser` to `InputPeer`
* `contacts.unblock` : id `e54100bd` → `bea65d50` , `id` from `InputUser` to `InputPeer`
* `messages.forwardMessages` : removed `grouped:flags.9?true`
* `messages.getMessagesViews` : id `c4c8a55d` → `5784d3e1` , result from `Vector<int>` to `messages.MessageViews`
* `messages.search` : id `8614ef68` → `4e17810b` , added `top_msg_id:flags.1?int`
* `messages.searchGlobal` : id `bf7225a4` → `4bc6589a` , added `filter:MessagesFilter` , added `min_date:int` , added `max_date:int`
* `messages.setTyping` : id `a3825e50` → `58943ee2` , added `flags:#` , added `top_msg_id:flags.0?int`

**Added types** : `MessageReplies` , `MessageReplyHeader` , `MessageViews` , `PeerBlocked` , `messages.DiscussionMessage` , `messages.MessageViews` , `stats.MessageStats`

**Removed types** : `ContactBlocked`

## Layer 118

2020-09-29 , [telegramdesktop/tdesktop@49c230b8](https://raw.githubusercontent.com/telegramdesktop/tdesktop/49c230b8982b8405bf032c57518c4de88166e832/Telegram/Resources/tl/api.tl) , compared with layer 117

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 4 | 0 | 1 |
| Methods | 1 | 0 | 3 |
| Types | 3 | 0 |  |

**Added constructors** : `help.countriesList` , `help.countriesListNotModified` , `help.country` , `help.countryCode`

**Changed constructors**

* `keyboardButtonCallback` : id `683a5e46` → `35bbdb6b` , added `flags:#` , added `requires_password:flags.0?true`

**Added methods** : `help.getCountriesList`

**Changed methods**

* `messages.getBotCallbackAnswer` : id `810a9fec` → `9342ca07` , added `password:flags.2?InputCheckPasswordSRP`
* `messages.sendEncrypted` : id `a9776773` → `44fa7a15` , added `flags:#` , added `silent:flags.0?true`
* `messages.sendEncryptedFile` : id `9a901b66` → `5559481d` , added `flags:#` , added `silent:flags.0?true`

**Added types** : `help.CountriesList` , `help.Country` , `help.CountryCode`

## Layer 117

2020-08-11 , [telegramdesktop/tdesktop@4bf6550e](https://raw.githubusercontent.com/telegramdesktop/tdesktop/4bf6550e24e46a2d8cab06b533a7e26e0d7da685/Telegram/Resources/tl/api.tl) , compared with layer 116

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 0 | 8 |
| Methods | 0 | 0 | 1 |
| Types | 0 | 0 |  |

**Added constructors** : `phoneConnectionWebrtc`

**Changed constructors**

* `channelFull` : `can_view_stats` from `flags.12?true` to `flags.20?true` , parameters reordered
* `phoneCall` : added `video:flags.6?true`
* `phoneCallAccepted` : `video` from `flags.5?true` to `flags.6?true`
* `phoneCallDiscarded` : `video` from `flags.5?true` to `flags.6?true`
* `phoneCallRequested` : `video` from `flags.5?true` to `flags.6?true`
* `phoneCallWaiting` : `video` from `flags.5?true` to `flags.6?true`
* `user` : added `apply_min_photo:flags.25?true`
* `userFull` : added `video_calls_available:flags.13?true`

**Changed methods**

* `photos.updateProfilePhoto` : id `f0bb5152` → `72d4742c` , result from `UserProfilePhoto` to `photos.Photo`

## Layer 116

2020-07-25 , [telegramdesktop/tdesktop@1a9c241b](https://raw.githubusercontent.com/telegramdesktop/tdesktop/1a9c241b9614aea6792d576689577ec8e06c44b7/Telegram/Resources/tl/api.tl) , compared with layer 115

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 6 | 0 | 7 |
| Methods | 4 | 0 | 1 |
| Types | 5 | 0 |  |

**Added constructors** : `globalPrivacySettings` , `stats.megagroupStats` , `statsGroupTopAdmin` , `statsGroupTopInviter` , `statsGroupTopPoster` , `updateChannelParticipant`

**Changed constructors**

* `chatPhoto` : id `475cdbd5` → `d20b9f3c` , added `flags:#` , added `has_video:flags.0?true`
* `encryptedChatRequested` : id `c878527e` → `62718a82` , added `flags:#` , added `folder_id:flags.0?int`
* `inputChatUploadedPhoto` : id `927c55b4` → `c642724e` , added `flags:#` , added `video:flags.1?InputFile` , added `video_start_ts:flags.2?double` , `file` from `InputFile` to `flags.0?InputFile`
* `peerSettings` : id `818426cd` → `733f2961` , added `autoarchived:flags.7?true` , added `geo_distance:flags.6?int`
* `photo` : id `d07504a5` → `fb197a65` , added `video_sizes:flags.1?Vector<VideoSize>`
* `userProfilePhoto` : id `ecd75d8c` → `69d3ab26` , added `flags:#` , added `has_video:flags.0?true`
* `videoSize` : id `435bb987` → `e831c556` , added `flags:#` , added `video_start_ts:flags.0?double`

**Added methods** : `account.getGlobalPrivacySettings` , `account.setGlobalPrivacySettings` , `help.dismissSuggestion` , `stats.getMegagroupStats`

**Changed methods**

* `photos.uploadProfilePhoto` : id `4f32c098` → `89f30f69` , added `flags:#` , added `video:flags.1?InputFile` , added `video_start_ts:flags.2?double` , `file` from `InputFile` to `flags.0?InputFile`

**Added types** : `GlobalPrivacySettings` , `StatsGroupTopAdmin` , `StatsGroupTopInviter` , `StatsGroupTopPoster` , `stats.MegagroupStats`

## Layer 115

2020-07-25 , [telegramdesktop/tdesktop@638d4d63](https://raw.githubusercontent.com/telegramdesktop/tdesktop/638d4d63c5f897b5f6761a9bf0e3ea40519aa016/Telegram/Resources/tl/api.tl) , compared with layer 114

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 4 | 1 |
| Methods | 0 | 1 | 0 |
| Types | 0 | 2 |  |

**Added constructors** : `chatInvitePeek`

**Removed constructors** : `foundGif` , `foundGifCached` , `inputMediaGifExternal` , `messages.foundGifs`

**Changed constructors**

* `inputMediaUploadedDocument` : added `force_file:flags.4?true`

**Removed methods** : `messages.searchGifs`

**Removed types** : `FoundGif` , `messages.FoundGifs`

## Layer 114

2020-06-01 , [telegramdesktop/tdesktop@33c1c48a](https://raw.githubusercontent.com/telegramdesktop/tdesktop/33c1c48ad9abb40454403fda0a0691899a5197d1/Telegram/Resources/tl/api.tl) , compared with layer 113

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 2 | 0 | 1 |
| Methods | 1 | 0 | 0 |
| Types | 1 | 0 |  |

**Added constructors** : `updatePhoneCallSignalingData` , `videoSize`

**Changed constructors**

* `document` : id `9ba29cc1` → `1e87342b` , added `video_thumbs:flags.1?Vector<VideoSize>`

**Added methods** : `phone.sendSignalingData`

**Added types** : `VideoSize`

## Layer 113

2020-04-30 , [telegramdesktop/tdesktop@266c1531](https://raw.githubusercontent.com/telegramdesktop/tdesktop/266c1531ceb61a9b91e7c067ba2702d8295966b3/Telegram/Resources/tl/api.tl) , compared with layer 112

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 2 | 2 | 1 |
| Methods | 2 | 1 | 1 |
| Types | 1 | 1 |  |

**Added constructors** : `help.promoData` , `help.promoDataEmpty`

**Removed constructors** : `help.proxyDataEmpty` , `help.proxyDataPromo`

**Changed constructors**

* `messageFwdHeader` : id `ec338270` → `353a686b` , added `psa_type:flags.6?string`

**Added methods** : `help.getPromoData` , `help.hidePromoData`

**Removed methods** : `help.getProxyData`

**Changed methods**

* `stats.getBroadcastStats` : id `e6300dba` → `ab42441a` , removed `tz_offset:int`

**Added types** : `help.PromoData`

**Removed types** : `help.ProxyData`

## Layer 112

2020-04-21 , [telegramdesktop/tdesktop@53df4d1b](https://raw.githubusercontent.com/telegramdesktop/tdesktop/53df4d1b10b3674424b775125509f2aafef3fb48/Telegram/Resources/tl/api.tl) , compared with layer 111

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 0 | 8 |
| Methods | 3 | 0 | 3 |
| Types | 0 | 0 |  |

**Changed constructors**

* `inputMediaDice` : id `aeffa807` → `e66fbf7b` , added `emoticon:string`
* `inputMediaPoll` : id `abe9ca25` → `0f94e5f1` , added `solution:flags.1?string` , added `solution_entities:flags.1?Vector<MessageEntity>`
* `inputStickerSetDice` : id `79e21a53` → `e67f520e` , added `emoticon:string`
* `messageMediaDice` : id `638fe46b` → `3f7ee58b` , added `emoticon:string`
* `messages.featuredStickers` : id `f89d88e5` → `b6abc341` , added `count:int`
* `messages.featuredStickersNotModified` : id `04ede3cf` → `c6dc0c66` , added `count:int`
* `poll` : id `d5529d06` → `86e18161` , added `close_period:flags.4?int` , added `close_date:flags.5?int`
* `pollResults` : id `c87024a2` → `badcc1a3` , added `solution:flags.4?string` , added `solution_entities:flags.4?Vector<MessageEntity>`

**Added methods** : `bots.setBotCommands` , `messages.getOldFeaturedStickers` , `stickers.setStickerSetThumb`

**Changed methods**

* `initConnection` : id `785188b8` → `c1cd5ea9` , added `params:flags.1?JSONValue`
* `stats.getBroadcastStats` : id `ab42441a` → `e6300dba` , added `tz_offset:int`
* `stickers.createStickerSet` : id `9bd86e6a` → `f1036780` , added `animated:flags.1?true` , added `thumb:flags.2?InputDocument`

## Layer 111

2020-03-27 , [telegramdesktop/tdesktop@ed715fb8](https://raw.githubusercontent.com/telegramdesktop/tdesktop/ed715fb8100f84ac328e9e022a43869a47da8b8e/Telegram/Resources/tl/api.tl) , compared with layer 110

The two layers come from different sources ( tdlib/td and telegramdesktop/tdesktop ) , only their API declarations are compared and a few of the differences can be specific to the client and not to the layer

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 17 | 0 | 4 |
| Methods | 6 | 0 | 0 |
| Types | 9 | 0 |  |

**Added constructors** : `dialogFilter` , `dialogFilterSuggested` , `inputMediaDice` , `inputStickerSetDice` , `messageInteractionCounters` , `messageMediaDice` , `null` , `stats.broadcastStats` , `statsAbsValueAndPrev` , `statsDateRangeDays` , `statsGraph` , `statsGraphAsync` , `statsGraphError` , `statsPercentValue` , `updateDialogFilter` , `updateDialogFilterOrder` , `updateDialogFilters`

**Changed constructors**

* `channelFull` : id `2d895c74` → `f0e6672a` , added `stats_dc:flags.12?int`
* `page` : id `ae891bec` → `98657f0d` , added `views:flags.3?int`
* `phoneCallProtocol` : id `a2bb35cb` → `fc878fc8` , added `library_versions:Vector<string>`
* `webPageNotModified` : id `85849473` → `7311ca11` , added `flags:#` , added `cached_page_views:flags.0?int`

**Added methods** : `messages.getDialogFilters` , `messages.getSuggestedDialogFilters` , `messages.updateDialogFilter` , `messages.updateDialogFiltersOrder` , `stats.getBroadcastStats` , `stats.loadAsyncGraph`

**Added types** : `DialogFilter` , `DialogFilterSuggested` , `MessageInteractionCounters` , `Null` , `StatsAbsValueAndPrev` , `StatsDateRangeDays` , `StatsGraph` , `StatsPercentValue` , `stats.BroadcastStats`

## Layer 110

2020-02-13 , [tdlib/td@30eaa49f](https://raw.githubusercontent.com/tdlib/td/30eaa49ffdbe03c1d0a788cbb7ecdd991d04b50f/td/generate/scheme/telegram_api.tl) , compared with layer 109

The two layers come from different sources ( telegramdesktop/tdesktop and tdlib/td ) , only their API declarations are compared and a few of the differences can be specific to the client and not to the layer

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 4 | 1 | 0 |
| Methods | 2 | 0 | 1 |
| Types | 2 | 1 |  |

**Added constructors** : `bankCardOpenUrl` , `messageEntityBankCard` , `payments.bankCardData` , `peerSelfLocated`

**Removed constructors** : `null`

**Added methods** : `messages.toggleStickerSets` , `payments.getBankCardData`

**Changed methods**

* `contacts.getLocated` : id `0a356056` → `d348bc44` , added `flags:#` , added `background:flags.1?true` , added `self_expires:flags.0?int`

**Added types** : `BankCardOpenUrl` , `payments.BankCardData`

**Removed types** : `Null`

## Layer 109

2020-01-23 , [telegramdesktop/tdesktop@d0597407](https://raw.githubusercontent.com/telegramdesktop/tdesktop/d0597407d8828b33c95f23b1dc5ccd2b91cd584b/Telegram/Resources/tl/api.tl) , compared with layer 108

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 6 | 3 | 4 |
| Methods | 1 | 2 | 1 |
| Types | 2 | 2 |  |

**Added constructors** : `keyboardButtonRequestPoll` , `messageUserVote` , `messageUserVoteInputOption` , `messageUserVoteMultiple` , `messages.votesList` , `updateMessagePollVote`

**Removed constructors** : `themeDocumentNotModified` , `wallet.liteResponse` , `wallet.secretSalt`

**Changed constructors**

* `inputMediaPoll` : id `06b3765b` → `abe9ca25` , added `flags:#` , added `correct_answers:flags.0?Vector<bytes>`
* `poll` : added `public_voters:flags.1?true` , added `multiple_choice:flags.2?true` , added `quiz:flags.3?true`
* `pollAnswerVoters` : added `correct:flags.1?true`
* `pollResults` : id `5755785a` → `c87024a2` , added `recent_voters:flags.3?Vector<int>`

**Added methods** : `messages.getPollVotes`

**Removed methods** : `wallet.getKeySecretSalt` , `wallet.sendLiteRequest`

**Changed methods**

* `upload.getFile` : added `cdn_supported:flags.1?true`

**Added types** : `MessageUserVote` , `messages.VotesList`

**Removed types** : `wallet.KeySecretSalt` , `wallet.LiteResponse`

## Layer 108

2019-12-29 , [telegramdesktop/tdesktop@49129c15](https://raw.githubusercontent.com/telegramdesktop/tdesktop/49129c1529a2c649c31043fa7d5dde9b5c49149e/Telegram/Resources/tl/api.tl) , compared with layer 107

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 0 | 1 |
| Methods | 0 | 0 | 0 |
| Types | 1 | 0 |  |

**Added constructors** : `webPageAttributeTheme`

**Changed constructors**

* `webPage` : id `fa64e172` → `e89c45b2` , added `attributes:flags.12?Vector<WebPageAttribute>` , removed `documents:flags.11?Vector<Document>`

**Added types** : `WebPageAttribute`

## Layer 107

2019-12-29 , [telegramdesktop/tdesktop@66204bae](https://raw.githubusercontent.com/telegramdesktop/tdesktop/66204bae95f8ba4e9da0495d04ee7f0468531e7b/Telegram/Resources/tl/api.tl) , compared with layer 106

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 18 | 0 | 3 |
| Methods | 7 | 0 | 2 |
| Types | 7 | 0 |  |

**Added constructors** : `account.contentSettings` , `auth.loginToken` , `auth.loginTokenMigrateTo` , `auth.loginTokenSuccess` , `baseThemeArctic` , `baseThemeClassic` , `baseThemeDay` , `baseThemeNight` , `baseThemeTinted` , `bind_auth_key_inner` , `inputPhotoLegacyFileLocation` , `inputThemeSettings` , `inputWallPaperNoFile` , `messages.inactiveChats` , `themeSettings` , `updateGeoLiveViewed` , `updateLoginToken` , `wallPaperNoFile`

**Changed constructors**

* `autoDownloadSettings` : id `d246fd47` → `e04232f3` , added `video_upload_maxbitrate:int`
* `theme` : id `f7d90ce0` → `028f1114` , added `settings:flags.3?ThemeSettings`
* `wallPaperSettings` : id `a12f40b8` → `05086cf8` , added `second_background_color:flags.4?int` , added `rotation:flags.4?int`

**Added methods** : `account.getContentSettings` , `account.getMultiWallPapers` , `account.setContentSettings` , `auth.acceptLoginToken` , `auth.exportLoginToken` , `auth.importLoginToken` , `channels.getInactiveChannels`

**Changed methods**

* `account.createTheme` : id `2b7ffd7f` → `8432c21f` , added `flags:#` , added `settings:flags.3?InputThemeSettings` , `document` from `InputDocument` to `flags.2?InputDocument`
* `account.updateTheme` : id `3b8ea202` → `5cb367d5` , added `settings:flags.3?InputThemeSettings`

**Added types** : `BaseTheme` , `BindAuthKeyInner` , `InputThemeSettings` , `ThemeSettings` , `account.ContentSettings` , `auth.LoginToken` , `messages.InactiveChats`

## Layer 106

2019-10-13 , [telegramdesktop/tdesktop@daa33a57](https://raw.githubusercontent.com/telegramdesktop/tdesktop/daa33a572695176283a29613f02f88739153351b/Telegram/Resources/tl/api.tl) , compared with layer 105

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 2 | 0 | 0 |
| Methods | 2 | 0 | 0 |
| Types | 2 | 0 |  |

**Added constructors** : `wallet.liteResponse` , `wallet.secretSalt`

**Added methods** : `wallet.getKeySecretSalt` , `wallet.sendLiteRequest`

**Added types** : `wallet.KeySecretSalt` , `wallet.LiteResponse`

## Layer 105

2019-09-05 , [telegramdesktop/tdesktop@ee210ea7](https://raw.githubusercontent.com/telegramdesktop/tdesktop/ee210ea701b6182c3c14ddf48e616ca1867d4a4e/Telegram/Resources/tl/api.tl) , compared with layer 104

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 12 | 0 | 7 |
| Methods | 11 | 0 | 6 |
| Types | 4 | 0 |  |

**Added constructors** : `account.themes` , `account.themesNotModified` , `inputPrivacyKeyAddedByPhone` , `inputTheme` , `inputThemeSlug` , `privacyKeyAddedByPhone` , `restrictionReason` , `theme` , `themeDocumentNotModified` , `updateDeleteScheduledMessages` , `updateNewScheduledMessage` , `updateTheme`

**Changed constructors**

* `channel` : id `4df30834` → `d31a961e` , `restriction_reason` from `flags.9?string` to `flags.9?Vector<RestrictionReason>`
* `channelFull` : added `has_scheduled:flags.19?true`
* `chatFull` : added `has_scheduled:flags.8?true`
* `message` : id `44f9b43d` → `452c0e65` , added `edit_hide:flags.21?true` , added `restriction_reason:flags.22?Vector<RestrictionReason>`
* `user` : id `2e13f4c3` → `938458c1` , `restriction_reason` from `flags.18?string` to `flags.18?Vector<RestrictionReason>`
* `userFull` : added `has_scheduled:flags.12?true`
* `webPage` : id `5f07b4bc` → `fa64e172` , added `documents:flags.11?Vector<Document>`

**Added methods** : `account.createTheme` , `account.getTheme` , `account.getThemes` , `account.installTheme` , `account.saveTheme` , `account.updateTheme` , `account.uploadTheme` , `messages.deleteScheduledMessages` , `messages.getScheduledHistory` , `messages.getScheduledMessages` , `messages.sendScheduledMessages`

**Changed methods**

* `messages.editMessage` : id `d116f31e` → `48f71778` , added `schedule_date:flags.15?int`
* `messages.forwardMessages` : id `708e0195` → `d9fee60e` , added `schedule_date:flags.10?int`
* `messages.sendInlineBotResult` : id `b16e06fe` → `220815b0` , added `schedule_date:flags.10?int`
* `messages.sendMedia` : id `b8d1262b` → `3491eba9` , added `schedule_date:flags.10?int`
* `messages.sendMessage` : id `fa88427a` → `520c3870` , added `schedule_date:flags.10?int`
* `messages.sendMultiMedia` : id `2095512f` → `cc0110cb` , added `schedule_date:flags.10?int`

**Added types** : `InputTheme` , `RestrictionReason` , `Theme` , `account.Themes`

## Layer 104

2019-08-09 , [telegramdesktop/tdesktop@b999d873](https://raw.githubusercontent.com/telegramdesktop/tdesktop/b999d873888d8154561317404b290ca402219122/Telegram/Resources/tl/api.tl) , compared with layer 103

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 4 | 2 | 7 |
| Methods | 1 | 1 | 3 |
| Types | 0 | 1 |  |

**Added constructors** : `auth.authorizationSignUpRequired` , `channelAdminLogEventActionToggleSlowMode` , `inputStickerSetAnimatedEmoji` , `payments.paymentVerificationNeeded`

**Removed constructors** : `auth.checkedPhone` , `payments.paymentVerficationNeeded`

**Changed constructors**

* `auth.sentCode` : id `38faab5f` → `5e002502` , removed `phone_registered:flags.0?true` , removed `terms_of_service:flags.3?help.TermsOfService`
* `channel` : added `slowmode_enabled:flags.22?true`
* `channelFull` : id `10916653` → `2d895c74` , added `slowmode_seconds:flags.17?int` , added `slowmode_next_send_date:flags.18?int`
* `channelParticipantAdmin` : id `5daa6e23` → `ccbebbaf` , added `rank:flags.2?string`
* `channelParticipantCreator` : id `e3e2e1f9` → `808d15a4` , added `flags:#` , added `rank:flags.0?string`
* `codeSettings` : id `302f59f3` → `debebe83` , added `allow_app_hash:flags.4?true` , removed `app_hash_persistent:flags.2?true` , removed `app_hash:flags.3?string`
* `help.appUpdate` : added `can_not_skip:flags.0?true` , removed `popup:flags.0?true`

**Added methods** : `channels.toggleSlowMode`

**Removed methods** : `contest.saveDeveloperInfo`

**Changed methods**

* `auth.signUp` : id `1b067634` → `80eee427` , removed `phone_code:string`
* `channels.editAdmin` : id `70f893ba` → `d33c8902` , added `rank:string`
* `upload.getFile` : id `e3a6cfb5` → `b15a9afc` , added `flags:#` , added `precise:flags.0?true`

**Removed types** : `auth.CheckedPhone`

## Layer 103

2019-07-15 , [telegramdesktop/tdesktop@3cda2677](https://raw.githubusercontent.com/telegramdesktop/tdesktop/3cda26778758f0b5dd8cb2739b6851df6992a55b/Telegram/Resources/scheme.tl) , compared with layer 102

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 0 | 1 |
| Methods | 0 | 0 | 1 |
| Types | 0 | 0 |  |

**Changed constructors**

* `channel` : added `has_geo:flags.21?true`

**Changed methods**

* `account.registerDevice` : id `5cbea590` → `68976c6f` , added `flags:#` , added `no_muted:flags.0?true`

## Layer 102

2019-06-21 , [telegramdesktop/tdesktop@14b82698](https://raw.githubusercontent.com/telegramdesktop/tdesktop/14b82698f8b17ae7ca2ae8c87c618cf06791fbdf/Telegram/Resources/scheme.tl) , compared with layer 101

The two layers come from different sources ( tdlib/td and telegramdesktop/tdesktop ) , only their API declarations are compared and a few of the differences can be specific to the client and not to the layer

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 12 | 7 | 5 |
| Methods | 8 | 4 | 4 |
| Types | 5 | 4 |  |

**Added constructors** : `auth.checkedPhone` , `channelAdminLogEventActionChangeLocation` , `channelLocation` , `channelLocationEmpty` , `http_wait` , `inputReportReasonGeoIrrelevant` , `null` , `p_q_inner_data` , `p_q_inner_data_temp` , `peerLocated` , `updatePeerLocated` , `updatePeerSettings`

**Removed constructors** : `contactLinkContact` , `contactLinkNone` , `contactLinkUnknown` , `contacts.link` , `updateContactLink` , `wallet.liteResponse` , `wallet.secretSalt`

**Changed constructors**

* `channelFull` : id `9882e516` → `10916653` , added `can_set_location:flags.16?true` , added `location:flags.15?ChannelLocation` , `linked_chat_id` from `flags.13?int` to `flags.14?int`
* `help.appUpdate` : added `popup:flags.0?true` , removed `can_not_skip:flags.0?true`
* `message` : added `from_scheduled:flags.18?true`
* `peerSettings` : added `add_contact:flags.1?true` , added `block_contact:flags.2?true` , added `share_contact:flags.3?true` , added `need_contacts_exception:flags.4?true` , added `report_geo:flags.5?true`
* `userFull` : id `745559cc` → `edf17c12` , added `settings:PeerSettings` , removed `link:contacts.Link`

**Added methods** : `channels.editCreator` , `channels.editLocation` , `contacts.acceptContact` , `contacts.addContact` , `contacts.getLocated` , `contest.saveDeveloperInfo` , `messages.hidePeerSettingsBar` , `req_pq`

**Removed methods** : `contacts.deleteContact` , `messages.hideReportSpam` , `wallet.getKeySecretSalt` , `wallet.sendLiteRequest`

**Changed methods**

* `channels.createChannel` : id `f4893d7f` → `3d5fb10f` , added `geo_point:flags.2?InputGeoPoint` , added `address:flags.2?string`
* `channels.getAdminedPublicChannels` : id `8d8d82d7` → `f8b036af` , added `flags:#` , added `by_location:flags.0?true` , added `check_limit:flags.1?true`
* `contacts.deleteContacts` : id `59ab389e` → `096a0e00` , result from `Bool` to `Updates`
* `messages.searchGlobal` : id `0f79c611` → `bf7225a4` , added `flags:#` , added `folder_id:flags.0?int`

**Added types** : `ChannelLocation` , `HttpWait` , `Null` , `PeerLocated` , `auth.CheckedPhone`

**Removed types** : `ContactLink` , `contacts.Link` , `wallet.KeySecretSalt` , `wallet.LiteResponse`

## Layer 101

2019-09-19 , [tdlib/td@87d875ca](https://raw.githubusercontent.com/tdlib/td/87d875ca81078313888dbe2854bfb486e0d0301e/td/generate/scheme/telegram_api.tl) , compared with layer 100

The two layers come from different sources ( telegramdesktop/tdesktop and tdlib/td ) , only their API declarations are compared and a few of the differences can be specific to the client and not to the layer

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 5 | 5 | 3 |
| Methods | 2 | 3 | 0 |
| Types | 2 | 3 |  |

**Added constructors** : `messageEntityBlockquote` , `messageEntityStrike` , `messageEntityUnderline` , `wallet.liteResponse` , `wallet.secretSalt`

**Removed constructors** : `auth.checkedPhone` , `http_wait` , `null` , `p_q_inner_data` , `p_q_inner_data_temp`

**Changed constructors**

* `help.appUpdate` : added `can_not_skip:flags.0?true` , removed `popup:flags.0?true`
* `message` : removed `from_scheduled:flags.18?true`
* `stickerSet` : added `animated:flags.5?true`

**Added methods** : `wallet.getKeySecretSalt` , `wallet.sendLiteRequest`

**Removed methods** : `channels.getBroadcastsForDiscussion` , `contest.saveDeveloperInfo` , `req_pq`

**Added types** : `wallet.KeySecretSalt` , `wallet.LiteResponse`

**Removed types** : `HttpWait` , `Null` , `auth.CheckedPhone`

## Layer 100

2019-05-27 , [telegramdesktop/tdesktop@c4aac5fa](https://raw.githubusercontent.com/telegramdesktop/tdesktop/c4aac5fa0e39a00212959abbbcdca0667c3436bd/Telegram/Resources/scheme.tl) , compared with layer 99

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 19 | 1 | 6 |
| Methods | 6 | 0 | 2 |
| Types | 2 | 0 |  |

**Added constructors** : `channelAdminLogEventActionChangeLinkedChat` , `inputChannelFromMessage` , `inputKeyboardButtonUrlAuth` , `inputPeerChannelFromMessage` , `inputPeerUserFromMessage` , `inputPrivacyKeyPhoneNumber` , `inputPrivacyValueAllowChatParticipants` , `inputPrivacyValueDisallowChatParticipants` , `inputUserFromMessage` , `keyboardButtonUrlAuth` , `messages.searchCounter` , `privacyKeyPhoneNumber` , `privacyValueAllowChatParticipants` , `privacyValueDisallowChatParticipants` , `topPeerCategoryForwardChats` , `topPeerCategoryForwardUsers` , `urlAuthResultAccepted` , `urlAuthResultDefault` , `urlAuthResultRequest`

**Removed constructors** : `contactLinkHasPhone`

**Changed constructors**

* `account.privacyRules` : id `554abb6f` → `50a04e45` , added `chats:Vector<Chat>`
* `channel` : added `has_link:flags.20?true`
* `channelFull` : id `03648977` → `9882e516` , added `linked_chat_id:flags.13?int`
* `message` : added `legacy:flags.19?true`
* `messageService` : added `legacy:flags.19?true`
* `messages.messagesSlice` : id `a6c47aaa` → `c8edce1e` , added `next_rate:flags.0?int`

**Added methods** : `channels.getBroadcastsForDiscussion` , `channels.getGroupsForDiscussion` , `channels.setDiscussionGroup` , `messages.acceptUrlAuth` , `messages.getSearchCounters` , `messages.requestUrlAuth`

**Changed methods**

* `contacts.getTopPeers` : added `forward_users:flags.4?true` , added `forward_chats:flags.5?true`
* `messages.searchGlobal` : id `9e3cacb0` → `0f79c611` , added `offset_rate:int` , removed `offset_date:int`

**Added types** : `UrlAuthResult` , `messages.SearchCounter`

## Layer 99

2019-04-25 , [telegramdesktop/tdesktop@905a024a](https://raw.githubusercontent.com/telegramdesktop/tdesktop/905a024aed3a0a94b1939dddf7cdfe2f0a211b9c/Telegram/Resources/scheme.tl) , compared with layer 98

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 7 | 0 | 12 |
| Methods | 2 | 0 | 3 |
| Types | 3 | 0 |  |

**Added constructors** : `dialogFolder` , `dialogPeerFolder` , `folder` , `folderPeer` , `inputDialogPeerFolder` , `inputFolderPeer` , `updateFolderPeers`

**Changed constructors**

* `channel` : added `scam:flags.19?true`
* `channelFull` : id `1c87a71a` → `03648977` , added `folder_id:flags.11?int` , added `pts:int`
* `chatFull` : id `22a235da` → `1b7c9db3` , added `folder_id:flags.11?int`
* `config` : id `e6ca25f6` → `330b4067` , added `pinned_infolder_count_max:int`
* `dialog` : id `e4def5db` → `2c171f72` , added `folder_id:flags.4?int`
* `updateDialogPinned` : id `19d27f3c` → `6e6fe51c` , added `folder_id:flags.1?int`
* `updatePinnedDialogs` : id `ea4cb65b` → `fa0f3ca2` , added `folder_id:flags.1?int`
* `updateReadChannelInbox` : id `4214f37f` → `330b5424` , added `flags:#` , added `folder_id:flags.0?int` , added `still_unread_count:int` , added `pts:int`
* `updateReadHistoryInbox` : id `9961fd5c` → `9c974fdf` , added `flags:#` , added `folder_id:flags.0?int` , added `still_unread_count:int`
* `updates.channelDifferenceTooLong` : id `6a9d7b35` → `a4bcc6fe` , added `dialog:Dialog` , removed `pts:int` , removed `top_message:int` , removed `read_inbox_max_id:int` , removed `read_outbox_max_id:int` , removed `unread_count:int` , removed `unread_mentions_count:int`
* `user` : added `scam:flags.24?true`
* `userFull` : id `8ea4a881` → `745559cc` , added `folder_id:flags.11?int`

**Added methods** : `folders.deleteFolder` , `folders.editPeerFolders`

**Changed methods**

* `messages.getDialogs` : id `b098aee6` → `a0ee3b73` , added `folder_id:flags.1?int`
* `messages.getPinnedDialogs` : id `e254d64e` → `d6b94df2` , added `folder_id:int`
* `messages.reorderPinnedDialogs` : id `5b51d63f` → `3b1adf37` , added `folder_id:int`

**Added types** : `Folder` , `FolderPeer` , `InputFolderPeer`

## Layer 98

2019-03-29 , [telegramdesktop/tdesktop@d36f6a03](https://raw.githubusercontent.com/telegramdesktop/tdesktop/d36f6a0322a52a7b46e7905fe694b2a12e3ba2c9/Telegram/Resources/scheme.tl) , compared with layer 97

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 5 | 2 | 13 |
| Methods | 1 | 0 | 2 |
| Types | 1 | 0 |  |

**Added constructors** : `emojiLanguage` , `fileLocationToBeDeprecated` , `inputPeerPhotoFileLocation` , `inputPhotoFileLocation` , `inputStickerSetThumb`

**Removed constructors** : `fileLocation` , `fileLocationUnavailable`

**Changed constructors**

* `channelAdminLogEventActionChangePhoto` : id `b82f55c3` → `434bd2af` , `prev_photo` from `ChatPhoto` to `Photo` , `new_photo` from `ChatPhoto` to `Photo`
* `chatInvite` : id `db74f558` → `dfc2f58e` , `photo` from `ChatPhoto` to `Photo`
* `chatPhoto` : id `6153276a` → `475cdbd5` , added `dc_id:int`
* `inputDocumentFileLocation` : id `196683d9` → `bad07584` , added `thumb_size:string`
* `messageActionPhoneCall` : added `video:flags.2?true`
* `phoneCall` : id `e6f9ddf3` → `8742ae7f` , added `connections:Vector<PhoneConnection>` , removed `connection:PhoneConnection` , removed `alternative_connections:Vector<PhoneConnection>`
* `phoneCallAccepted` : id `6d003d3f` → `997c454a` , added `flags:#` , added `video:flags.5?true`
* `phoneCallDiscarded` : added `video:flags.5?true`
* `phoneCallRequested` : id `83761ce4` → `87eabb53` , added `flags:#` , added `video:flags.5?true`
* `phoneCallWaiting` : added `video:flags.5?true`
* `photo` : id `9c477dd8` → `d07504a5` , added `dc_id:int`
* `stickerSet` : id `6a90bcb7` → `eeb46f27` , added `thumb_dc_id:flags.4?int`
* `userProfilePhoto` : id `d559d8c8` → `ecd75d8c` , added `dc_id:int`

**Added methods** : `messages.getEmojiKeywordsLanguages`

**Changed methods**

* `phone.discardCall` : id `78d413a6` → `b2cbc1c0` , added `flags:#` , added `video:flags.0?true`
* `phone.requestCall` : id `5b95b3d4` → `42ff96ed` , added `flags:#` , added `video:flags.0?true`

**Added types** : `EmojiLanguage`

## Layer 97

2019-03-24 , [telegramdesktop/tdesktop@6d1193a7](https://raw.githubusercontent.com/telegramdesktop/tdesktop/6d1193a751e2b2651d0459a306a25c728ac6fa71/Telegram/Resources/scheme.tl) , compared with layer 96

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 8 | 0 | 2 |
| Methods | 3 | 0 | 1 |
| Types | 3 | 0 |  |

**Added constructors** : `emojiKeyword` , `emojiKeywordDeleted` , `emojiKeywordsDifference` , `emojiURL` , `inputPrivacyKeyForwards` , `inputPrivacyKeyProfilePhoto` , `privacyKeyForwards` , `privacyKeyProfilePhoto`

**Changed constructors**

* `messageFwdHeader` : id `559ebe6d` → `ec338270` , added `from_name:flags.5?string`
* `stickerSet` : id `5585a139` → `6a90bcb7` , added `thumb:flags.4?PhotoSize`

**Added methods** : `messages.getEmojiKeywords` , `messages.getEmojiKeywordsDifference` , `messages.getEmojiURL`

**Changed methods**

* `messages.deleteHistory` : added `revoke:flags.1?true`

**Added types** : `EmojiKeyword` , `EmojiKeywordsDifference` , `EmojiURL`

## Layer 96

2019-03-24 , [telegramdesktop/tdesktop@0cd7399d](https://raw.githubusercontent.com/telegramdesktop/tdesktop/0cd7399dc91240ebbe36c9a2f570e34d26f17787/Telegram/Resources/scheme.tl) , compared with layer 95

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 2 | 0 | 1 |
| Methods | 2 | 0 | 2 |
| Types | 2 | 0 |  |

**Added constructors** : `account.autoDownloadSettings` , `autoDownloadSettings`

**Changed constructors**

* `updateChatPinnedMessage` : id `22893b26` → `e10db349` , added `version:int`

**Added methods** : `account.getAutoDownloadSettings` , `account.saveAutoDownloadSettings`

**Changed methods**

* `messages.getStatsURL` : id `83f6c0cd` → `812c2ae6` , added `flags:#` , added `dark:flags.0?true` , added `params:string`
* `phone.setCallRating` : id `1c536a34` → `59ead627` , added `flags:#` , added `user_initiative:flags.0?true`

**Added types** : `AutoDownloadSettings` , `account.AutoDownloadSettings`

## Layer 95

2019-03-12 , [telegramdesktop/tdesktop@13a9b967](https://raw.githubusercontent.com/telegramdesktop/tdesktop/13a9b967e99192d52e2b9663d60a9e25804af362/Telegram/Resources/scheme.tl) , compared with layer 94

Layer 94 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 0 | 1 |
| Methods | 4 | 0 | 0 |
| Types | 1 | 0 |  |

**Added constructors** : `wallPaperSettings`

**Changed constructors**

* `wallPaper` : id `f04f8e04` → `a437c3ed` , added `pattern:flags.3?true` , added `dark:flags.4?true` , added `settings:flags.2?WallPaperSettings`

**Added methods** : `account.installWallPaper` , `account.resetWallPapers` , `account.saveWallPaper` , `account.uploadWallPaper`

**Added types** : `WallPaperSettings`

## Layer 94

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/94.json) , compared with layer 93

Layer 94 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 0 | 0 |
| Methods | 0 | 0 | 4 |
| Types | 1 | 0 |  |

**Added constructors** : `codeSettings`

**Changed methods**

* `account.sendChangePhoneCode` : id `08e57deb` → `82574ae5` , added `settings:CodeSettings` , removed `flags:#` , removed `allow_flashcall:flags.0?true` , removed `current_number:flags.0?Bool`
* `account.sendConfirmPhoneCode` : id `1516d7bd` → `1b3faa88` , added `settings:CodeSettings` , removed `flags:#` , removed `allow_flashcall:flags.0?true` , removed `current_number:flags.0?Bool`
* `account.sendVerifyPhoneCode` : id `823380b4` → `a5a35695` , added `settings:CodeSettings` , removed `flags:#` , removed `allow_flashcall:flags.0?true` , removed `current_number:flags.0?Bool`
* `auth.sendCode` : id `86aef0ec` → `a677244f` , added `settings:CodeSettings` , removed `flags:#` , removed `allow_flashcall:flags.0?true` , removed `current_number:flags.0?Bool`

**Added types** : `CodeSettings`

## Layer 93

2019-01-17 , [telegramdesktop/tdesktop@d2d6b319](https://raw.githubusercontent.com/telegramdesktop/tdesktop/d2d6b319b649e7e07e172cea18a814e3a17395f3/Telegram/Resources/scheme.tl) , compared with layer 92

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 10 | 4 | 7 |
| Methods | 6 | 4 | 4 |
| Types | 4 | 2 |  |

**Added constructors** : `account.wallPapers` , `account.wallPapersNotModified` , `channelAdminLogEventActionDefaultBannedRights` , `channelAdminLogEventActionStopPoll` , `channelParticipantsContacts` , `chatAdminRights` , `chatBannedRights` , `inputWallPaper` , `inputWallPaperSlug` , `updateChatDefaultBannedRights`

**Removed constructors** : `channelAdminRights` , `channelBannedRights` , `updateChatAdmins` , `wallPaperSolid`

**Changed constructors**

* `channel` : id `c88974ac` → `4df30834` , added `default_banned_rights:flags.18?ChatBannedRights` , removed `editor:flags.3?true` , removed `democracy:flags.10?true` , `admin_rights` from `flags.14?ChannelAdminRights` to `flags.14?ChatAdminRights` , `banned_rights` from `flags.15?ChannelBannedRights` to `flags.15?ChatBannedRights`
* `channelParticipantAdmin` : id `a82fa898` → `5daa6e23` , added `self:flags.1?true` , `inviter_id` from `int` to `flags.1?int` , `admin_rights` from `ChannelAdminRights` to `ChatAdminRights`
* `channelParticipantBanned` : id `222c1886` → `1c0facaf` , `banned_rights` from `ChannelBannedRights` to `ChatBannedRights`
* `chat` : id `d91cdd54` → `3bda1bde` , added `admin_rights:flags.14?ChatAdminRights` , added `default_banned_rights:flags.18?ChatBannedRights` , removed `admins_enabled:flags.3?true` , removed `admin:flags.4?true`
* `chatFull` : id `edd2a791` → `22a235da` , added `can_set_username:flags.7?true` , added `about:string`
* `document` : id `59534e4c` → `9ba29cc1` , added `flags:#` , added `thumbs:flags.0?Vector<PhotoSize>` , removed `thumb:PhotoSize`
* `wallPaper` : id `ccb03657` → `f04f91ec` , added `flags:#` , added `creator:flags.0?true` , added `default:flags.1?true` , added `access_hash:long` , added `slug:string` , added `document:Document` , removed `title:string` , removed `sizes:Vector<PhotoSize>` , removed `color:int` , `id` from `int` to `long`

**Added methods** : `account.getWallPaper` , `account.installWallPaper` , `account.saveWallPaper` , `account.uploadWallPaper` , `messages.editChatAbout` , `messages.editChatDefaultBannedRights`

**Removed methods** : `channels.editAbout` , `channels.exportInvite` , `channels.toggleInvites` , `messages.toggleChatAdmins`

**Changed methods**

* `account.getWallPapers` : id `c04cfac2` → `aabb1763` , added `hash:int` , result from `Vector<WallPaper>` to `account.WallPapers`
* `channels.editAdmin` : id `20b88214` → `70f893ba` , `admin_rights` from `ChannelAdminRights` to `ChatAdminRights`
* `channels.editBanned` : id `bfd915cd` → `72796912` , `banned_rights` from `ChannelBannedRights` to `ChatBannedRights`
* `messages.exportChatInvite` : id `7d885289` → `0df7534c` , added `peer:InputPeer` , removed `chat_id:int`

**Added types** : `ChatAdminRights` , `ChatBannedRights` , `InputWallPaper` , `account.WallPapers`

**Removed types** : `ChannelAdminRights` , `ChannelBannedRights`

## Layer 92

2019-01-17 , [telegramdesktop/tdesktop@47edb71a](https://raw.githubusercontent.com/telegramdesktop/tdesktop/47edb71a683d50ab0382d2d50c841bddcc25a49c/Telegram/Resources/scheme.tl) , compared with layer 91

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 0 | 1 |
| Methods | 0 | 0 | 0 |
| Types | 0 | 0 |  |

**Added constructors** : `photoStrippedSize`

**Changed constructors**

* `messages.messagesSlice` : id `0b446ae3` → `a6c47aaa` , added `flags:#` , added `inexact:flags.1?true`

## Layer 91

2018-12-21 , [telegramdesktop/tdesktop@6d9f40db](https://raw.githubusercontent.com/telegramdesktop/tdesktop/6d9f40db30c8fb01313fd332960df54a236e681a/Telegram/Resources/scheme.tl) , compared with layer 90

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 9 | 0 | 5 |
| Methods | 5 | 1 | 3 |
| Types | 6 | 0 |  |

**Added constructors** : `chatOnlines` , `inputMediaPoll` , `messageMediaPoll` , `poll` , `pollAnswer` , `pollAnswerVoters` , `pollResults` , `statsURL` , `updateMessagePoll`

**Changed constructors**

* `channelFull` : id `76af5481` → `1c87a71a` , added `can_view_stats:flags.12?true` , added `online_count:flags.13?int`
* `config` : added `pfs_enabled:flags.13?true`
* `inputMediaGeoLive` : id `7b1a118f` → `ce4e82fd` , added `flags:#` , added `stopped:flags.0?true` , `period` from `int` to `flags.1?int`
* `messageActionContactSignUp` : id `70ef8294` → `f3f25f76` , removed `flags:#` , removed `silent:flags.0?true`
* `messages.channelMessages` : added `inexact:flags.1?true`

**Added methods** : `contacts.deleteByPhones` , `messages.getOnlines` , `messages.getPollResults` , `messages.getStatsURL` , `messages.sendVote`

**Removed methods** : `channels.updatePinnedMessage`

**Changed methods**

* `messages.editInlineBotMessage` : id `adc3e828` → `83557dba` , removed `stop_geo_live:flags.12?true` , removed `geo_point:flags.13?InputGeoPoint`
* `messages.editMessage` : id `c000e4c8` → `d116f31e` , removed `stop_geo_live:flags.12?true` , removed `geo_point:flags.13?InputGeoPoint`
* `messages.sendInlineBotResult` : added `hide_via:flags.11?true`

**Added types** : `ChatOnlines` , `Poll` , `PollAnswer` , `PollAnswerVoters` , `PollResults` , `StatsURL`

## Layer 90

2018-12-17 , [telegramdesktop/tdesktop@7960706e](https://raw.githubusercontent.com/telegramdesktop/tdesktop/7960706e60940dd4b52e302f10de697da0dff063/Telegram/Resources/scheme.tl) , compared with layer 89

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 9 | 1 | 3 |
| Methods | 4 | 2 | 0 |
| Types | 2 | 0 |  |

**Added constructors** : `inputReportReasonChildAbuse` , `jsonArray` , `jsonBool` , `jsonNull` , `jsonNumber` , `jsonObject` , `jsonObjectValue` , `jsonString` , `messageActionContactSignUp`

**Removed constructors** : `updateContactRegistered`

**Changed constructors**

* `inputAppEvent` : id `770656a8` → `1d1b1245` , `data` from `string` to `JSONValue`
* `langPackLanguage` : added `beta:flags.3?true`
* `page` : added `v2:flags.2?true`

**Added methods** : `account.getContactSignUpNotification` , `account.getNotifyExceptions` , `account.setContactSignUpNotification` , `help.getAppConfig`

**Removed methods** : `contacts.exportCard` , `contacts.importCard`

**Added types** : `JSONObjectValue` , `JSONValue`

## Layer 89

2018-11-20 , [telegramdesktop/tdesktop@155b8f1c](https://raw.githubusercontent.com/telegramdesktop/tdesktop/155b8f1c45960edefe5c7a40c031dd716aa63f2a/Telegram/Resources/scheme.tl) , compared with layer 88

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 4 | 0 | 3 |
| Methods | 6 | 0 | 0 |
| Types | 2 | 0 |  |

**Added constructors** : `help.supportName` , `help.userInfo` , `help.userInfoEmpty` , `textAnchor`

**Changed constructors**

* `langPackLanguage` : id `0651b98d` → `eeca5ce3` , added `translations_url:string`
* `page` : id `f199a0a8` → `ae891bec` , added `url:string`
* `pageRelatedArticle` : id `f186f93c` → `b390dc08` , added `author:flags.3?string` , added `published_date:flags.4?int`

**Added methods** : `account.cancelPasswordEmail` , `account.confirmPasswordEmail` , `account.resendPasswordEmail` , `help.editUserInfo` , `help.getSupportName` , `help.getUserInfo`

**Added types** : `help.SupportName` , `help.UserInfo`

## Layer 88

2018-11-16 , [telegramdesktop/tdesktop@5174c002](https://raw.githubusercontent.com/telegramdesktop/tdesktop/5174c002cfd6b5b5d3b9ba461520246583fd6068/Telegram/Resources/scheme.tl) , compared with layer 87

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 22 | 2 | 10 |
| Methods | 0 | 0 | 0 |
| Types | 6 | 0 |  |

**Added constructors** : `inputPrivacyKeyPhoneP2P` , `page` , `pageBlockDetails` , `pageBlockKicker` , `pageBlockMap` , `pageBlockOrderedList` , `pageBlockRelatedArticles` , `pageBlockTable` , `pageCaption` , `pageListItemBlocks` , `pageListItemText` , `pageListOrderedItemBlocks` , `pageListOrderedItemText` , `pageRelatedArticle` , `pageTableCell` , `pageTableRow` , `privacyKeyPhoneP2P` , `textImage` , `textMarked` , `textPhone` , `textSubscript` , `textSuperscript`

**Removed constructors** : `pageFull` , `pagePart`

**Changed constructors**

* `authorization` : id `7bf2e6f6` → `ad01d61d` , added `current:flags.0?true` , added `official_app:flags.1?true` , added `password_pending:flags.2?true` , `flags` from `int` to `#` , parameters reordered
* `pageBlockAudio` : id `31b81a7f` → `804361ea` , `caption` from `RichText` to `PageCaption`
* `pageBlockCollage` : id `08b31c4f` → `65a0fa4d` , `caption` from `RichText` to `PageCaption`
* `pageBlockEmbed` : id `cde200d1` → `a8718dc5` , `w` from `int` to `flags.5?int` , `h` from `int` to `flags.5?int` , `caption` from `RichText` to `PageCaption`
* `pageBlockEmbedPost` : id `292c7be9` → `f259a80b` , `caption` from `RichText` to `PageCaption`
* `pageBlockList` : id `3a58c7f4` → `e4e88011` , removed `ordered:Bool` , `items` from `Vector<RichText>` to `Vector<PageListItem>`
* `pageBlockPhoto` : id `e9c69982` → `1759c560` , added `flags:#` , added `url:flags.0?string` , added `webpage_id:flags.0?long` , `caption` from `RichText` to `PageCaption`
* `pageBlockSlideshow` : id `130c8963` → `031f9590` , `caption` from `RichText` to `PageCaption`
* `pageBlockVideo` : id `d9d71866` → `7c8fe7b6` , `caption` from `RichText` to `PageCaption`
* `phoneCall` : id `ffe6ab67` → `e6f9ddf3` , added `flags:#` , added `p2p_allowed:flags.5?true`

**Added types** : `PageCaption` , `PageListItem` , `PageListOrderedItem` , `PageRelatedArticle` , `PageTableCell` , `PageTableRow`

## Layer 87

2018-11-16 , [telegramdesktop/tdesktop@228fb2f8](https://raw.githubusercontent.com/telegramdesktop/tdesktop/228fb2f80d7218c081cb95fdd839dbfac0253506/Telegram/Resources/scheme.tl) , compared with layer 86

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 4 | 0 | 6 |
| Methods | 3 | 0 | 1 |
| Types | 0 | 0 |  |

**Added constructors** : `inputNotifyBroadcasts` , `notifyBroadcasts` , `updateChatPinnedMessage` , `updateUserPinnedMessage`

**Changed constructors**

* `chatFull` : id `2e02a614` → `edd2a791` , added `flags:#` , added `pinned_msg_id:flags.6?int` , `chat_photo` from `Photo` to `flags.2?Photo` , `bot_info` from `Vector<BotInfo>` to `flags.3?Vector<BotInfo>`
* `config` : id `3213dbba` → `e6ca25f6` , added `base_lang_pack_version:flags.2?int`
* `langPackLanguage` : id `117698f1` → `0651b98d` , added `flags:#` , added `official:flags.0?true` , added `rtl:flags.2?true` , added `base_lang_code:flags.1?string` , added `plural_code:string` , added `strings_count:int` , added `translated_count:int`
* `message` : added `from_scheduled:flags.18?true`
* `updateLangPackTooLong` : id `10c2404b` → `46560264` , added `lang_code:string`
* `userFull` : id `0f220f3f` → `8ea4a881` , added `can_pin_message:flags.7?true` , added `pinned_msg_id:flags.6?int`

**Added methods** : `contacts.getContactIDs` , `langpack.getLanguage` , `messages.updatePinnedMessage`

**Changed methods**

* `langpack.getDifference` : id `0b2e4d7d` → `9d51e814` , added `lang_code:string`

## Layer 86

2018-08-20 , [telegramdesktop/tdesktop@83988591](https://raw.githubusercontent.com/telegramdesktop/tdesktop/839885910ca627663329ad3a1737564c787821ec/Telegram/Resources/scheme.tl) , compared with layer 85

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 0 | 2 |
| Methods | 0 | 0 | 0 |
| Types | 0 | 0 |  |

**Changed constructors**

* `document` : id `ca84c039` → `59534e4c` , removed `version:int`
* `inputDocumentFileLocation` : id `a9b915b0` → `196683d9` , removed `version:int`

## Layer 85

2018-08-20 , [telegramdesktop/tdesktop@ee16070a](https://raw.githubusercontent.com/telegramdesktop/tdesktop/ee16070abe19ee904594871e55053ef84841f912/Telegram/Resources/scheme.tl) , compared with layer 84

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 7 | 0 | 10 |
| Methods | 1 | 0 | 3 |
| Types | 2 | 0 |  |

**Added constructors** : `help.passportConfig` , `help.passportConfigNotModified` , `secureRequiredType` , `secureRequiredTypeOneOf` , `secureValueError` , `secureValueErrorTranslationFile` , `secureValueErrorTranslationFiles`

**Changed constructors**

* `account.authorizationForm` : id `cb976d53` → `ad2e1cd8` , removed `selfie_required:flags.1?true` , `required_types` from `Vector<SecureValueType>` to `Vector<SecureRequiredType>`
* `document` : id `87232bc7` → `ca84c039` , added `file_reference:bytes`
* `fileLocation` : id `53d69076` → `091d11eb` , added `file_reference:bytes`
* `inputDocument` : id `18798952` → `1abfb575` , added `file_reference:bytes`
* `inputDocumentFileLocation` : id `430f0724` → `a9b915b0` , added `file_reference:bytes`
* `inputFileLocation` : id `14637196` → `dfdaabe1` , added `file_reference:bytes`
* `inputPhoto` : id `fb95c6c4` → `3bb3b94a` , added `file_reference:bytes`
* `inputSecureValue` : id `067872e8` → `db21d0a7` , added `translation:flags.6?Vector<InputSecureFile>`
* `photo` : id `9288dd29` → `9c477dd8` , added `file_reference:bytes`
* `secureValue` : id `b4b4b699` → `187fa0ca` , added `translation:flags.6?Vector<SecureFile>`

**Added methods** : `help.getPassportConfig`

**Changed methods**

* `langpack.getLangPack` : id `9ab5c58e` → `f2f2330a` , added `lang_pack:string`
* `langpack.getLanguages` : id `800fd57d` → `42c6978f` , added `lang_pack:string`
* `langpack.getStrings` : id `2e1ee318` → `efea3803` , added `lang_pack:string`

**Added types** : `SecureRequiredType` , `help.PassportConfig`

## Layer 84

2018-08-11 , [telegramdesktop/tdesktop@bdab4770](https://raw.githubusercontent.com/telegramdesktop/tdesktop/bdab4770409cfa6eb15380ecff0504dd7577105f/Telegram/Resources/scheme.tl) , compared with layer 83

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 3 | 1 | 1 |
| Methods | 0 | 0 | 4 |
| Types | 1 | 0 |  |

**Added constructors** : `inputCheckPasswordEmpty` , `inputCheckPasswordSRP` , `passwordKdfAlgoSHA256SHA256PBKDF2HMACSHA512iter100000SHA256ModPow`

**Removed constructors** : `passwordKdfAlgoSHA256SHA256PBKDF2HMACSHA512iter100000`

**Changed constructors**

* `account.password` : id `68873ba5` → `ad2641f8` , added `srp_B:flags.2?bytes` , added `srp_id:flags.2?long`

**Changed methods**

* `account.getPasswordSettings` : id `bc8d11bb` → `9cd4eaf9` , added `password:InputCheckPasswordSRP` , removed `current_password_hash:bytes`
* `account.getTmpPassword` : id `4a82327e` → `449e0b51` , added `password:InputCheckPasswordSRP` , removed `password_hash:bytes`
* `account.updatePasswordSettings` : id `fa7c4b86` → `a59b102f` , added `password:InputCheckPasswordSRP` , removed `current_password_hash:bytes`
* `auth.checkPassword` : id `0a63011e` → `d18b4d16` , added `password:InputCheckPasswordSRP` , removed `password_hash:bytes`

**Added types** : `InputCheckPasswordSRP`

## Layer 83

2018-08-04 , [telegramdesktop/tdesktop@550c159c](https://raw.githubusercontent.com/telegramdesktop/tdesktop/550c159ca8ee1c39bdb3d86f706357b4e4c2fb12/Telegram/Resources/scheme.tl) , compared with layer 82

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 7 | 1 | 4 |
| Methods | 1 | 0 | 1 |
| Types | 3 | 0 |  |

**Added constructors** : `inputReportReasonCopyright` , `passwordKdfAlgoSHA256SHA256PBKDF2HMACSHA512iter100000` , `passwordKdfAlgoUnknown` , `securePasswordKdfAlgoPBKDF2HMACSHA512iter100000` , `securePasswordKdfAlgoSHA512` , `securePasswordKdfAlgoUnknown` , `secureSecretSettings`

**Removed constructors** : `account.noPassword`

**Changed constructors**

* `account.password` : id `ca39b447` → `68873ba5` , added `has_password:flags.2?true` , added `current_algo:flags.2?PasswordKdfAlgo` , added `new_algo:PasswordKdfAlgo` , added `new_secure_algo:SecurePasswordKdfAlgo` , removed `current_salt:bytes` , removed `new_salt:bytes` , removed `new_secure_salt:bytes` , `hint` from `string` to `flags.3?string` , `email_unconfirmed_pattern` from `string` to `flags.4?string` , parameters reordered
* `account.passwordInputSettings` : id `21ffa60d` → `c23727c9` , added `new_algo:flags.0?PasswordKdfAlgo` , added `new_secure_settings:flags.2?SecureSecretSettings` , removed `new_salt:flags.0?bytes` , removed `new_secure_salt:flags.2?bytes` , removed `new_secure_secret:flags.2?bytes` , removed `new_secure_secret_id:flags.2?long`
* `account.passwordSettings` : id `7bd9c3f1` → `9a5c33e5` , added `flags:#` , added `secure_settings:flags.1?SecureSecretSettings` , removed `secure_salt:bytes` , removed `secure_secret:bytes` , removed `secure_secret_id:long` , `email` from `string` to `flags.0?string`
* `help.appUpdate` : id `8987f311` → `1da7158f` , added `flags:#` , added `popup:flags.0?true` , added `version:string` , added `entities:Vector<MessageEntity>` , added `document:flags.1?Document` , removed `critical:Bool` , `url` from `string` to `flags.2?string` , parameters reordered

**Added methods** : `messages.clearAllDrafts`

**Changed methods**

* `help.getAppUpdate` : id `ae2de196` → `522d5a7d` , added `source:string`

**Added types** : `PasswordKdfAlgo` , `SecurePasswordKdfAlgo` , `SecureSecretSettings`

## Layer 82

2018-06-27 , [telegramdesktop/tdesktop@ff53404d](https://raw.githubusercontent.com/telegramdesktop/tdesktop/ff53404d5bd1926d0ceca7f74c5aa47604d939aa/Telegram/Resources/scheme.tl) , compared with layer 81

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 4 | 0 | 9 |
| Methods | 3 | 0 | 1 |
| Types | 0 | 0 |  |

**Added constructors** : `contacts.topPeersDisabled` , `inputWebFileGeoPointLocation` , `messages.dialogsNotModified` , `updateDialogUnreadMark`

**Changed constructors**

* `botInlineMessageMediaContact` : id `35edb4d4` → `18d1cdc2` , added `vcard:string`
* `config` : id `eb7bb160` → `3213dbba` , added `dc_txt_domain_name:string` , added `gif_search_username:flags.9?string` , added `venue_search_username:flags.10?string` , added `img_search_username:flags.11?string` , added `static_maps_provider:flags.12?string` , added `caption_length_max:int` , added `message_length_max:int` , added `webfile_dc_id:int`
* `dialog` : added `unread_mark:flags.3?true`
* `draftMessageEmpty` : id `ba4baec5` → `1b0c841a` , added `flags:#` , added `date:flags.0?int`
* `geoPoint` : id `2049d70c` → `0296f104` , added `access_hash:long`
* `inputBotInlineMessageMediaContact` : id `2daf01a7` → `a6edbffd` , added `vcard:string`
* `inputMediaContact` : id `a6e45987` → `f8ab7dfb` , added `vcard:string`
* `messageMediaContact` : id `5e7d2f39` → `cbf24940` , added `vcard:string`
* `webDocument` : id `c61acbd8` → `1c570ed1` , removed `dc_id:int`

**Added methods** : `contacts.toggleTopPeers` , `messages.getDialogUnreadMarks` , `messages.markDialogUnread`

**Changed methods**

* `messages.getDialogs` : id `191ba9c5` → `b098aee6` , added `hash:int`

## Layer 81

2018-06-24 , [telegramdesktop/tdesktop@54cab2c5](https://raw.githubusercontent.com/telegramdesktop/tdesktop/54cab2c5a502c9ea3171cfe029c2bcba5628e995/Telegram/Resources/scheme.tl) , compared with layer 80

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 8 | 2 | 2 |
| Methods | 7 | 1 | 0 |
| Types | 2 | 0 |  |

**Added constructors** : `account.takeout` , `inputTakeoutFileLocation` , `savedPhoneContact` , `secureValueErrorFrontSide` , `secureValueErrorReverseSide` , `secureValueTypeInternalPassport` , `secureValueTypePassportRegistration` , `secureValueTypeTemporaryRegistration`

**Removed constructors** : `inputWebFileGeoMessageLocation` , `inputWebFileGeoPointLocation`

**Changed constructors**

* `inputSecureValue` : id `c0da30f0` → `067872e8` , added `front_side:flags.1?InputSecureFile` , added `reverse_side:flags.2?InputSecureFile` , `files` from `flags.1?Vector<InputSecureFile>` to `flags.4?Vector<InputSecureFile>` , `plain_data` from `flags.2?SecurePlainData` to `flags.5?SecurePlainData` , parameters reordered
* `secureValue` : id `ec4134c8` → `b4b4b699` , added `front_side:flags.1?SecureFile` , added `reverse_side:flags.2?SecureFile` , `files` from `flags.1?Vector<SecureFile>` to `flags.4?Vector<SecureFile>` , `plain_data` from `flags.2?SecurePlainData` to `flags.5?SecurePlainData` , parameters reordered

**Added methods** : `account.finishTakeoutSession` , `account.initTakeoutSession` , `channels.getLeftChannels` , `contacts.getSaved` , `invokeWithMessagesRange` , `invokeWithTakeout` , `messages.getSplitRanges`

**Removed methods** : `auth.sendInvites`

**Added types** : `SavedContact` , `account.Takeout`

## Layer 80

2018-06-03 , [telegramdesktop/tdesktop@ab5f35e9](https://raw.githubusercontent.com/telegramdesktop/tdesktop/ab5f35e9529ef7bdb517bbb81b23bf0446b5795e/Telegram/Resources/scheme.tl) , compared with layer 79

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 34 | 0 | 6 |
| Methods | 14 | 1 | 0 |
| Types | 14 | 0 |  |

**Added constructors** : `account.authorizationForm` , `account.sentEmailCode` , `help.deepLinkInfo` , `help.deepLinkInfoEmpty` , `help.termsOfServiceUpdate` , `help.termsOfServiceUpdateEmpty` , `inputSecureFile` , `inputSecureFileLocation` , `inputSecureFileUploaded` , `inputSecureValue` , `messageActionSecureValuesSent` , `messageActionSecureValuesSentMe` , `secureCredentialsEncrypted` , `secureData` , `secureFile` , `secureFileEmpty` , `securePlainEmail` , `securePlainPhone` , `secureValue` , `secureValueErrorData` , `secureValueErrorFile` , `secureValueErrorFiles` , `secureValueErrorSelfie` , `secureValueHash` , `secureValueTypeAddress` , `secureValueTypeBankStatement` , `secureValueTypeDriverLicense` , `secureValueTypeEmail` , `secureValueTypeIdentityCard` , `secureValueTypePassport` , `secureValueTypePersonalDetails` , `secureValueTypePhone` , `secureValueTypeRentalAgreement` , `secureValueTypeUtilityBill`

**Changed constructors**

* `account.noPassword` : id `96dabc18` → `5ea182f6` , added `new_secure_salt:bytes` , added `secure_random:bytes`
* `account.password` : id `7c18141c` → `ca39b447` , added `flags:#` , added `has_secure_values:flags.1?true` , added `new_secure_salt:bytes` , added `secure_random:bytes` , `has_recovery` from `Bool` to `flags.0?true` , parameters reordered
* `account.passwordInputSettings` : id `86916deb` → `21ffa60d` , added `new_secure_salt:flags.2?bytes` , added `new_secure_secret:flags.2?bytes` , added `new_secure_secret_id:flags.2?long`
* `account.passwordSettings` : id `b7b72ab3` → `7bd9c3f1` , added `secure_salt:bytes` , added `secure_secret:bytes` , added `secure_secret_id:long`
* `auth.sentCode` : id `5e002502` → `38faab5f` , added `terms_of_service:flags.3?help.TermsOfService`
* `help.termsOfService` : id `f1ee3e90` → `780a0310` , added `flags:#` , added `popup:flags.0?true` , added `id:DataJSON` , added `entities:Vector<MessageEntity>` , added `min_age_confirm:flags.1?int`

**Added methods** : `account.acceptAuthorization` , `account.deleteSecureValue` , `account.getAllSecureValues` , `account.getAuthorizationForm` , `account.getSecureValue` , `account.saveSecureValue` , `account.sendVerifyEmailCode` , `account.sendVerifyPhoneCode` , `account.verifyEmail` , `account.verifyPhone` , `help.acceptTermsOfService` , `help.getDeepLinkInfo` , `help.getTermsOfServiceUpdate` , `users.setSecureValueErrors`

**Removed methods** : `help.getTermsOfService`

**Added types** : `InputSecureFile` , `InputSecureValue` , `SecureCredentialsEncrypted` , `SecureData` , `SecureFile` , `SecurePlainData` , `SecureValue` , `SecureValueError` , `SecureValueHash` , `SecureValueType` , `account.AuthorizationForm` , `account.SentEmailCode` , `help.DeepLinkInfo` , `help.TermsOfServiceUpdate`

## Layer 79

2018-05-30 , [telegramdesktop/tdesktop@734c4108](https://raw.githubusercontent.com/telegramdesktop/tdesktop/734c41087901b974a130c1f053251bb7ae908666/Telegram/Resources/scheme.tl) , compared with layer 78

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 2 | 6 | 5 |
| Methods | 0 | 1 | 4 |
| Types | 0 | 2 |  |

**Added constructors** : `inputWebFileGeoMessageLocation` , `inputWebFileGeoPointLocation`

**Removed constructors** : `inputNotifyAll` , `inputPeerNotifyEventsAll` , `inputPeerNotifyEventsEmpty` , `notifyAll` , `peerNotifyEventsAll` , `peerNotifyEventsEmpty`

**Changed constructors**

* `botInlineMessageMediaVenue` : id `4366232e` → `8a86659c` , added `venue_type:string`
* `inputBotInlineMessageMediaVenue` : id `aaafadc8` → `417bbf11` , added `venue_type:string`
* `inputPeerNotifySettings` : id `38935eb2` → `9c3d198e` , `show_previews` from `flags.0?true` to `flags.0?Bool` , `silent` from `flags.1?true` to `flags.1?Bool` , `mute_until` from `int` to `flags.2?int` , `sound` from `string` to `flags.3?string`
* `messages.stickers` : id `8a8ecd32` → `e4599bbd` , `hash` from `string` to `int`
* `peerNotifySettings` : id `9acda4c0` → `af509d20` , `show_previews` from `flags.0?true` to `flags.0?Bool` , `silent` from `flags.1?true` to `flags.1?Bool` , `mute_until` from `int` to `flags.2?int` , `sound` from `string` to `flags.3?string`

**Removed methods** : `auth.checkPhone`

**Changed methods**

* `help.getTermsOfService` : id `350170f3` → `8e59b7e7` , added `country_iso2:string`
* `messages.editInlineBotMessage` : id `b0e08243` → `adc3e828` , added `media:flags.14?InputMedia`
* `messages.editMessage` : id `05d1b8dd` → `c000e4c8` , added `media:flags.14?InputMedia`
* `messages.getStickers` : id `85cb5182` → `043d4f2c` , removed `flags:#` , removed `exclude_featured:flags.0?true` , `hash` from `string` to `int`

**Removed types** : `InputPeerNotifyEvents` , `PeerNotifyEvents`

## Layer 78

2018-05-18 , [telegramdesktop/tdesktop@4478c0a1](https://raw.githubusercontent.com/telegramdesktop/tdesktop/4478c0a1432929340649c3ec5f8434836fe3e2bd/Telegram/Resources/scheme.tl) , compared with layer 77

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 9 | 12 | 4 |
| Methods | 2 | 6 | 2 |
| Types | 4 | 4 |  |

**Added constructors** : `accessPointRule` , `help.proxyDataEmpty` , `help.proxyDataPromo` , `inputClientProxy` , `ipPort` , `ipPortSecret` , `p_q_inner_data_dc` , `p_q_inner_data_temp` , `p_q_inner_data_temp_dc`

**Removed constructors** : `channels.feedSources` , `channels.feedSourcesNotModified` , `dialogFeed` , `dialogPeerFeed` , `feedBroadcasts` , `feedBroadcastsUngrouped` , `feedPosition` , `inputDialogPeerFeed` , `messages.feedMessages` , `messages.feedMessagesNotModified` , `peerNotifySettingsEmpty` , `updateReadFeed`

**Changed constructors**

* `channel` : removed `feed_id:flags.18?int`
* `config` : id `86b5778e` → `eb7bb160` , added `blocked_mode:flags.8?true` , added `autoupdate_url_prefix:flags.7?string`
* `dcOption` : id `05d8c6cc` → `18b7a10d` , added `secret:flags.10?bytes`
* `help.configSimple` : id `d997c3c5` → `5a592a6c` , added `rules:vector<AccessPointRule>` , removed `dc_id:int` , removed `ip_port_list:Vector<ipPort>`

**Added methods** : `help.getProxyData` , `req_pq_multi`

**Removed methods** : `channels.changeFeedBroadcast` , `channels.getFeed` , `channels.getFeedSources` , `channels.readFeed` , `channels.searchFeed` , `channels.setFeedBroadcasts`

**Changed methods**

* `initConnection` : id `c7481da6` → `785188b8` , added `flags:#` , added `proxy:flags.0?InputClientProxy`
* `messages.getDialogs` : id `05c0fae2` → `191ba9c5` , removed `feed_id:flags.1?int`

**Added types** : `AccessPointRule` , `InputClientProxy` , `IpPort` , `help.ProxyData`

**Removed types** : `FeedBroadcasts` , `FeedPosition` , `channels.FeedSources` , `messages.FeedMessages`

## Layer 77

2018-03-06 , [telegramdesktop/tdesktop@0f901b37](https://raw.githubusercontent.com/telegramdesktop/tdesktop/0f901b3728d604ccc55b0d30d3386fcc447151af/Telegram/Resources/scheme.tl) , compared with layer 76

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 11 | 0 | 1 |
| Methods | 6 | 1 | 1 |
| Types | 4 | 0 |  |

**Added constructors** : `channels.feedSources` , `channels.feedSourcesNotModified` , `dialogFeed` , `dialogPeerFeed` , `feedBroadcasts` , `feedBroadcastsUngrouped` , `feedPosition` , `inputDialogPeerFeed` , `messages.feedMessages` , `messages.feedMessagesNotModified` , `updateReadFeed`

**Changed constructors**

* `channel` : id `450b7115` → `c88974ac` , added `feed_id:flags.18?int`

**Added methods** : `channels.changeFeedBroadcast` , `channels.getFeed` , `channels.getFeedSources` , `channels.readFeed` , `channels.searchFeed` , `channels.setFeedBroadcasts`

**Removed methods** : `req_pq_multi`

**Changed methods**

* `messages.getDialogs` : id `191ba9c5` → `05c0fae2` , added `feed_id:flags.1?int`

**Added types** : `FeedBroadcasts` , `FeedPosition` , `channels.FeedSources` , `messages.FeedMessages`

## Layer 76

2018-03-08 , [telegramdesktop/tdesktop@56fece62](https://raw.githubusercontent.com/telegramdesktop/tdesktop/56fece62166a37d540bc92d7ecc4af1c63d67cb5/Telegram/Resources/scheme.tl) , compared with layer 75

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 12 | 13 | 19 |
| Methods | 8 | 7 | 10 |
| Types | 5 | 6 |  |

**Added constructors** : `account.webAuthorizations` , `fileHash` , `inputMessageID` , `inputMessagePinned` , `inputMessageReplyTo` , `messageActionBotAllowed` , `messageEntityCashtag` , `messageEntityPhone` , `messages.foundStickerSets` , `messages.foundStickerSetsNotModified` , `webAuthorization` , `webDocumentNoProxy`

**Removed constructors** : `cdnFileHash` , `channels.feedSources` , `channels.feedSourcesNotModified` , `dialogFeed` , `dialogPeerFeed` , `disabledFeature` , `feedBroadcasts` , `feedBroadcastsUngrouped` , `feedPosition` , `inputDialogPeerFeed` , `messages.feedMessages` , `messages.feedMessagesNotModified` , `updateReadFeed`

**Changed constructors**

* `botInlineMessageMediaAuto` : id `0a74b15b` → `764cf810` , added `message:string` , added `entities:flags.1?Vector<MessageEntity>` , removed `caption:string`
* `botInlineResult` : id `9bebaeb9` → `11965f3a` , added `thumb:flags.4?WebDocument` , added `content:flags.5?WebDocument` , removed `thumb_url:flags.4?string` , removed `content_url:flags.5?string` , removed `content_type:flags.5?string` , removed `w:flags.6?int` , removed `h:flags.6?int` , removed `duration:flags.7?int`
* `channel` : id `c88974ac` → `450b7115` , removed `feed_id:flags.18?int`
* `config` : id `9c840964` → `86b5778e` , added `preload_featured_stickers:flags.4?true` , added `ignore_phone_entities:flags.5?true` , added `revoke_pm_inbox:flags.6?true` , added `revoke_time_limit:int` , added `revoke_pm_time_limit:int` , removed `chat_big_size:int` , removed `disabled_features:Vector<DisabledFeature>`
* `documentAttributeVideo` : added `supports_streaming:flags.1?true`
* `inputBotInlineMessageMediaAuto` : id `292fed13` → `3380c786` , added `message:string` , added `entities:flags.1?Vector<MessageEntity>` , removed `caption:string`
* `inputBotInlineResult` : id `2cbbe15a` → `88bf9319` , added `thumb:flags.4?InputWebDocument` , added `content:flags.5?InputWebDocument` , removed `thumb_url:flags.4?string` , removed `content_url:flags.5?string` , removed `content_type:flags.5?string` , removed `w:flags.6?int` , removed `h:flags.6?int` , removed `duration:flags.7?int`
* `inputMediaDocument` : id `5acb668e` → `23ab23d2` , removed `caption:string`
* `inputMediaDocumentExternal` : id `b6f74335` → `fb52dc99` , removed `caption:string`
* `inputMediaPhoto` : id `81fa373a` → `b3ba0635` , removed `caption:string`
* `inputMediaPhotoExternal` : id `0922aec1` → `e5bbfe1a` , removed `caption:string`
* `inputMediaUploadedDocument` : id `e39621fd` → `5b38c6c1` , removed `caption:string`
* `inputMediaUploadedPhoto` : id `2f37e231` → `1e287d04` , removed `caption:string`
* `inputSingleMedia` : id `5eaa7809` → `1cc6e91f` , added `flags:#` , added `message:string` , added `entities:flags.0?Vector<MessageEntity>`
* `messageMediaDocument` : id `7c4414d3` → `9cb070d7` , removed `caption:flags.1?string`
* `messageMediaPhoto` : id `b5223b0f` → `695150d7` , removed `caption:flags.1?string`
* `messages.recentStickers` : id `5ce20970` → `22f3afb3` , added `packs:Vector<StickerPack>` , added `dates:Vector<int>`
* `stickerSet` : id `cd303b41` → `5585a139` , added `installed_date:flags.0?int` , removed `installed:flags.0?true`
* `upload.fileCdnRedirect` : id `ea52fe5a` → `f18cda44` , added `file_hashes:Vector<FileHash>` , removed `cdn_file_hashes:Vector<CdnFileHash>`

**Added methods** : `account.getWebAuthorizations` , `account.resetWebAuthorization` , `account.resetWebAuthorizations` , `messages.getStickers` , `messages.report` , `messages.searchStickerSets` , `req_pq_multi` , `upload.getFileHashes`

**Removed methods** : `channels.changeFeedBroadcast` , `channels.getFeed` , `channels.getFeedSources` , `channels.readFeed` , `channels.searchFeed` , `channels.setFeedBroadcasts` , `messages.forwardMessage`

**Changed methods**

* `account.registerDevice` : id `001389cc` → `5cbea590` , added `secret:bytes`
* `channels.getMessages` : id `93d7b347` → `ad8c9a23` , `id` from `Vector<int>` to `Vector<InputMessage>`
* `messages.getDialogs` : id `05c0fae2` → `191ba9c5` , removed `feed_id:flags.1?int`
* `messages.getMessages` : id `4222fa74` → `63c66506` , `id` from `Vector<int>` to `Vector<InputMessage>`
* `messages.getRecentLocations` : id `249431e2` → `bbc45b09` , added `hash:int`
* `messages.getWebPagePreview` : id `25223e24` → `8b68b0cc` , added `flags:#` , added `entities:flags.3?Vector<MessageEntity>`
* `messages.search` : id `039e9ea0` → `8614ef68` , added `hash:int`
* `messages.sendMedia` : id `c8f16791` → `b8d1262b` , added `message:string` , added `entities:flags.3?Vector<MessageEntity>`
* `upload.getCdnFileHashes` : id `f715c87b` → `4da54231` , result from `Vector<CdnFileHash>` to `Vector<FileHash>`
* `upload.reuploadCdnFile` : id `1af91c09` → `9b2754a8` , result from `Vector<CdnFileHash>` to `Vector<FileHash>`

**Added types** : `FileHash` , `InputMessage` , `WebAuthorization` , `account.WebAuthorizations` , `messages.FoundStickerSets`

**Removed types** : `CdnFileHash` , `DisabledFeature` , `FeedBroadcasts` , `FeedPosition` , `channels.FeedSources` , `messages.FeedMessages`

## Layer 75

2018-02-08 , [telegramdesktop/tdesktop@31234cb4](https://raw.githubusercontent.com/telegramdesktop/tdesktop/31234cb487adc363b008aa83085cbed9e29b7c50/Telegram/Resources/scheme.tl) , compared with layer 74

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 13 | 0 | 3 |
| Methods | 6 | 0 | 4 |
| Types | 6 | 0 |  |

**Added constructors** : `channels.feedSources` , `channels.feedSourcesNotModified` , `dialogFeed` , `dialogPeer` , `dialogPeerFeed` , `feedBroadcasts` , `feedBroadcastsUngrouped` , `feedPosition` , `inputDialogPeer` , `inputDialogPeerFeed` , `messages.feedMessages` , `messages.feedMessagesNotModified` , `updateReadFeed`

**Changed constructors**

* `channel` : id `450b7115` → `c88974ac` , added `feed_id:flags.18?int`
* `updateDialogPinned` : id `d711a2cc` → `19d27f3c` , `peer` from `Peer` to `DialogPeer`
* `updatePinnedDialogs` : id `d8caf68d` → `ea4cb65b` , `order` from `flags.0?Vector<Peer>` to `flags.0?Vector<DialogPeer>`

**Added methods** : `channels.changeFeedBroadcast` , `channels.getFeed` , `channels.getFeedSources` , `channels.readFeed` , `channels.searchFeed` , `channels.setFeedBroadcasts`

**Changed methods**

* `messages.getDialogs` : id `191ba9c5` → `05c0fae2` , added `feed_id:flags.1?int`
* `messages.getPeerDialogs` : id `2d9776b9` → `e470bcfd` , `peers` from `Vector<InputPeer>` to `Vector<InputDialogPeer>`
* `messages.reorderPinnedDialogs` : id `959ff644` → `5b51d63f` , `order` from `Vector<InputPeer>` to `Vector<InputDialogPeer>`
* `messages.toggleDialogPin` : id `3289be6a` → `a731e257` , `peer` from `InputPeer` to `InputDialogPeer`

**Added types** : `DialogPeer` , `FeedBroadcasts` , `FeedPosition` , `InputDialogPeer` , `channels.FeedSources` , `messages.FeedMessages`

## Layer 74

2018-02-08 , [telegramdesktop/tdesktop@05e36a06](https://raw.githubusercontent.com/telegramdesktop/tdesktop/05e36a064ff038d1a20b4d1ae5a7fc350e4b70ca/Telegram/Resources/scheme.tl) , compared with layer 73

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 0 | 4 |
| Methods | 0 | 0 | 3 |
| Types | 0 | 0 |  |

**Changed constructors**

* `channelAdminRights` : added `manage_call:flags.10?true`
* `contacts.found` : id `1aa1f784` → `b3134d9d` , added `my_results:Vector<Peer>`
* `exportedMessageLink` : id `1f486803` → `5dab1af4` , added `html:string`
* `inputPaymentCredentialsAndroidPay` : id `795667a6` → `ca05d50e` , added `google_transaction_id:string`

**Changed methods**

* `account.registerDevice` : id `637ea878` → `001389cc` , added `app_sandbox:Bool` , added `other_uids:Vector<int>`
* `account.unregisterDevice` : id `65c55b40` → `3076c4bf` , added `other_uids:Vector<int>`
* `channels.exportMessageLink` : id `c846d22d` → `ceb77163` , added `grouped:Bool`

## Layer 73

2017-12-05 , [telegramdesktop/tdesktop@1d85c8a6](https://raw.githubusercontent.com/telegramdesktop/tdesktop/1d85c8a6b6a4bd3bb45cb9a1d5a68e2c473dd8b2/Telegram/Resources/scheme.tl) , compared with layer 72

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 0 | 6 |
| Methods | 2 | 0 | 1 |
| Types | 1 | 0 |  |

**Added constructors** : `inputSingleMedia`

**Changed constructors**

* `channel` : id `0cb44b1c` → `450b7115` , added `participants_count:flags.17?int`
* `config` : added `default_p2p_contacts:flags.3?true`
* `inputMediaInvoice` : id `92153685` → `f4e096c3` , added `provider_data:DataJSON`
* `invoice` : added `phone_to_provider:flags.6?true` , added `email_to_provider:flags.7?true`
* `message` : id `90dddc11` → `44f9b43d` , added `grouped_id:flags.17?long`
* `messageFwdHeader` : id `fadff4ac` → `559ebe6d` , added `saved_from_peer:flags.4?Peer` , added `saved_from_msg_id:flags.4?int`

**Added methods** : `messages.sendMultiMedia` , `messages.uploadEncryptedFile`

**Changed methods**

* `messages.forwardMessages` : added `grouped:flags.9?true`

**Added types** : `InputSingleMedia`

## Layer 72

2017-11-20 , [telegramdesktop/tdesktop@bccd8018](https://raw.githubusercontent.com/telegramdesktop/tdesktop/bccd80187489a5a1e94d1adb7de7c72275a62f1a/Telegram/Resources/scheme.tl) , compared with layer 71

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 17 | 1 | 9 |
| Methods | 5 | 0 | 4 |
| Types | 2 | 0 |  |

**Added constructors** : `channelAdminLogEventActionTogglePreHistoryHidden` , `channels.channelParticipantsNotModified` , `help.recentMeUrls` , `inputMediaGeoLive` , `inputMessagesFilterContacts` , `inputMessagesFilterGeo` , `inputPaymentCredentialsAndroidPay` , `inputPaymentCredentialsApplePay` , `messageActionCustomAction` , `messageMediaGeoLive` , `messages.messagesNotModified` , `recentMeUrlChat` , `recentMeUrlChatInvite` , `recentMeUrlStickerSet` , `recentMeUrlUnknown` , `recentMeUrlUser` , `updateChannelAvailableMessages`

**Removed constructors** : `inputMessagesFilterPhotoVideoDocuments`

**Changed constructors**

* `botInlineMessageMediaGeo` : id `3a8fd8b8` → `b722de65` , added `period:int`
* `channelFull` : id `17f45fcf` → `76af5481` , added `hidden_prehistory:flags.10?true` , added `available_min_id:flags.9?int`
* `config` : id `8df376a4` → `9c840964` , added `channels_read_media_period:int`
* `inputBotInlineMessageMediaGeo` : id `f4a59de1` → `c1b15d65` , added `period:int`
* `inputMediaUploadedDocument` : added `nosound_video:flags.3?true`
* `inputMediaVenue` : id `2827a81a` → `c13d1c11` , added `venue_type:string`
* `messageMediaVenue` : id `7912b71f` → `2ec0533f` , added `venue_type:string`
* `messages.botCallbackAnswer` : added `native_ui:flags.4?true`
* `messages.botResults` : id `ccd3563d` → `947ca848` , added `users:Vector<User>`

**Added methods** : `channels.deleteHistory` , `channels.togglePreHistoryHidden` , `help.getRecentMeUrls` , `messages.getRecentLocations` , `messages.readMentions`

**Changed methods**

* `channels.getParticipants` : id `24d98f92` → `123e05e9` , added `hash:int`
* `messages.editInlineBotMessage` : id `130c2c85` → `b0e08243` , added `stop_geo_live:flags.12?true` , added `geo_point:flags.13?InputGeoPoint`
* `messages.editMessage` : id `ce91e4ca` → `05d1b8dd` , added `stop_geo_live:flags.12?true` , added `geo_point:flags.13?InputGeoPoint`
* `messages.getHistory` : id `afa92846` → `dcbb8260` , added `hash:int`

**Added types** : `RecentMeUrl` , `help.RecentMeUrls`

## Layer 71

2017-08-25 , [telegramdesktop/tdesktop@b0cc61c6](https://raw.githubusercontent.com/telegramdesktop/tdesktop/b0cc61c621c1643c1180921a83540c59be9642a3/Telegram/Resources/scheme.tl) , compared with layer 70

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 7 | 0 | 5 |
| Methods | 6 | 0 | 3 |
| Types | 1 | 0 |  |

**Added constructors** : `channelAdminLogEventActionChangeStickerSet` , `inputMessagesFilterMyMentions` , `messages.favedStickers` , `messages.favedStickersNotModified` , `updateChannelReadMessagesContents` , `updateContactsReset` , `updateFavedStickers`

**Changed constructors**

* `channelFull` : id `95cb5f57` → `17f45fcf` , added `can_set_stickers:flags.7?true` , added `stickerset:flags.8?StickerSet`
* `config` : id `7feec888` → `8df376a4` , added `stickers_faved_limit:int`
* `contacts.contacts` : id `6f8b8cb2` → `eae87e42` , added `saved_count:int`
* `dialog` : id `66ffba14` → `e4def5db` , added `unread_mentions_count:int`
* `updates.channelDifferenceTooLong` : id `410dee07` → `6a9d7b35` , added `unread_mentions_count:int`

**Added methods** : `channels.readMessageContents` , `channels.setStickers` , `contacts.resetSaved` , `messages.faveSticker` , `messages.getFavedStickers` , `messages.getUnreadMentions`

**Changed methods**

* `contacts.getContacts` : id `22c6aa08` → `c023849f` , `hash` from `string` to `int`
* `contacts.importContacts` : id `da30b32d` → `2c800be5` , removed `replace:Bool`
* `messages.search` : id `f288a275` → `039e9ea0` , added `offset_id:int` , added `add_offset:int` , added `min_id:int` , removed `offset:int` , parameters reordered

**Added types** : `messages.FavedStickers`

## Layer 70

2017-07-23 , [telegramdesktop/tdesktop@cf02a4cc](https://raw.githubusercontent.com/telegramdesktop/tdesktop/cf02a4cc3173871a6dbb2bb1725ded2f4a5c0e42/Telegram/Resources/scheme.tl) , compared with layer 69

Layer 69 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 2 | 1 | 11 |
| Methods | 2 | 0 | 1 |
| Types | 1 | 0 |  |

**Added constructors** : `cdnFileHash` , `messageActionScreenshotTaken`

**Removed constructors** : `inputMediaUploadedThumbDocument`

**Changed constructors**

* `inputMediaDocument` : id `1a77f29c` → `5acb668e` , added `flags:#` , added `ttl_seconds:flags.0?int`
* `inputMediaDocumentExternal` : id `e5e9607c` → `b6f74335` , added `flags:#` , added `ttl_seconds:flags.0?int`
* `inputMediaPhoto` : id `e9bfb4f3` → `81fa373a` , added `flags:#` , added `ttl_seconds:flags.0?int`
* `inputMediaPhotoExternal` : id `b55f4f18` → `0922aec1` , added `flags:#` , added `ttl_seconds:flags.0?int`
* `inputMediaUploadedDocument` : id `d070f1e9` → `e39621fd` , added `nosound_video:flags.3?true` , added `thumb:flags.2?InputFile` , added `ttl_seconds:flags.1?int`
* `inputMediaUploadedPhoto` : id `630c9af1` → `2f37e231` , added `ttl_seconds:flags.1?int`
* `message` : id `c09be45f` → `90dddc11` , added `post_author:flags.16?string`
* `messageFwdHeader` : id `c786ddcb` → `fadff4ac` , added `post_author:flags.3?string`
* `messageMediaDocument` : id `f3e02ea8` → `7c4414d3` , added `flags:#` , added `ttl_seconds:flags.2?int` , `document` from `Document` to `flags.0?Document` , `caption` from `string` to `flags.1?string`
* `messageMediaPhoto` : id `3d8ce53d` → `b5223b0f` , added `flags:#` , added `ttl_seconds:flags.2?int` , `photo` from `Photo` to `flags.0?Photo` , `caption` from `string` to `flags.1?string`
* `upload.fileCdnRedirect` : id `1508485a` → `ea52fe5a` , added `cdn_file_hashes:Vector<CdnFileHash>`

**Added methods** : `messages.sendScreenshotNotification` , `upload.getCdnFileHashes`

**Changed methods**

* `upload.reuploadCdnFile` : id `2e7a2020` → `1af91c09` , result from `Bool` to `Vector<CdnFileHash>`

**Added types** : `CdnFileHash`

## Layer 69

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/69.json) , compared with layer 68

Layer 69 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 0 | 1 |
| Methods | 0 | 0 | 0 |
| Types | 1 | 0 |  |

**Added constructors** : `popularContact`

**Changed constructors**

* `contacts.importedContacts` : id `ad524315` → `77d01c3b` , added `popular_invites:Vector<PopularContact>`

**Added types** : `PopularContact`

## Layer 68

2017-06-29 , [telegramdesktop/tdesktop@330b4a0b](https://raw.githubusercontent.com/telegramdesktop/tdesktop/330b4a0b0098ab2b5b18330008a4b42a693e1d82/Telegram/Resources/scheme.tl) , compared with layer 67

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 25 | 6 | 7 |
| Methods | 5 | 1 | 4 |
| Types | 6 | 1 |  |

**Added constructors** : `channelAdminLogEvent` , `channelAdminLogEventActionChangeAbout` , `channelAdminLogEventActionChangePhoto` , `channelAdminLogEventActionChangeTitle` , `channelAdminLogEventActionChangeUsername` , `channelAdminLogEventActionDeleteMessage` , `channelAdminLogEventActionEditMessage` , `channelAdminLogEventActionParticipantInvite` , `channelAdminLogEventActionParticipantJoin` , `channelAdminLogEventActionParticipantLeave` , `channelAdminLogEventActionParticipantToggleAdmin` , `channelAdminLogEventActionParticipantToggleBan` , `channelAdminLogEventActionToggleInvites` , `channelAdminLogEventActionToggleSignatures` , `channelAdminLogEventActionUpdatePinned` , `channelAdminLogEventsFilter` , `channelAdminRights` , `channelBannedRights` , `channelParticipantAdmin` , `channelParticipantBanned` , `channelParticipantsBanned` , `channelParticipantsSearch` , `channels.adminLogResults` , `pageBlockAudio` , `topPeerCategoryPhoneCalls`

**Removed constructors** : `channelParticipantEditor` , `channelParticipantKicked` , `channelParticipantModerator` , `channelRoleEditor` , `channelRoleEmpty` , `channelRoleModerator`

**Changed constructors**

* `channel` : id `a14dca52` → `0cb44b1c` , added `admin_rights:flags.14?ChannelAdminRights` , added `banned_rights:flags.15?ChannelBannedRights` , removed `kicked:flags.1?true` , removed `editor:flags.3?true` , removed `moderator:flags.4?true`
* `channelForbidden` : id `8537784f` → `289da732` , added `until_date:flags.16?int`
* `channelFull` : id `c3d5512f` → `95cb5f57` , added `banned_count:flags.2?int`
* `channelParticipantsKicked` : id `3c37bb7a` → `a3b54985` , added `q:string`
* `dcOption` : added `static:flags.4?true`
* `pageFull` : id `d7a19d69` → `556ec7aa` , added `documents:Vector<Document>` , removed `videos:Vector<Document>`
* `pagePart` : id `8dee6c44` → `8e3f9ebe` , added `documents:Vector<Document>` , removed `videos:Vector<Document>`

**Added methods** : `channels.editBanned` , `channels.getAdminLog` , `stickers.addStickerToSet` , `stickers.changeStickerPosition` , `stickers.removeStickerFromSet`

**Removed methods** : `channels.kickFromChannel`

**Changed methods**

* `channels.editAdmin` : id `eb7611d0` → `20b88214` , added `admin_rights:ChannelAdminRights` , removed `role:ChannelParticipantRole`
* `contacts.getTopPeers` : added `phone_calls:flags.3?true`
* `messages.search` : id `d4569248` → `f288a275` , added `from_id:flags.0?InputUser`
* `stickers.createStickerSet` : id `4da2730c` → `9bd86e6a` , result from `Bool` to `messages.StickerSet`

**Added types** : `ChannelAdminLogEvent` , `ChannelAdminLogEventAction` , `ChannelAdminLogEventsFilter` , `ChannelAdminRights` , `ChannelBannedRights` , `channels.AdminLogResults`

**Removed types** : `ChannelParticipantRole`

## Layer 67

2017-06-29 , [telegramdesktop/tdesktop@8ae159dd](https://raw.githubusercontent.com/telegramdesktop/tdesktop/8ae159dd66599ee8bea55af854bd126e05a72af4/Telegram/Resources/scheme.tl) , compared with layer 66

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 9 | 0 | 1 |
| Methods | 6 | 0 | 1 |
| Types | 5 | 0 |  |

**Added constructors** : `help.configSimple` , `inputStickerSetItem` , `langPackDifference` , `langPackLanguage` , `langPackString` , `langPackStringDeleted` , `langPackStringPluralized` , `updateLangPack` , `updateLangPackTooLong`

**Changed constructors**

* `config` : id `cb601684` → `7feec888` , added `suggested_lang_code:flags.2?string` , added `lang_pack_version:flags.2?int`

**Added methods** : `langpack.getDifference` , `langpack.getLangPack` , `langpack.getLanguages` , `langpack.getStrings` , `messages.uploadMedia` , `stickers.createStickerSet`

**Changed methods**

* `initConnection` : id `69796de9` → `c7481da6` , added `system_lang_code:string` , added `lang_pack:string`

**Added types** : `InputStickerSetItem` , `LangPackDifference` , `LangPackLanguage` , `LangPackString` , `help.ConfigSimple`

## Layer 66

2017-04-21 , [telegramdesktop/tdesktop@9eea4fcf](https://raw.githubusercontent.com/telegramdesktop/tdesktop/9eea4fcf0318a56310d66731367d233ebbe2c621/Telegram/Resources/scheme.tl) , compared with layer 65

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 10 | 0 | 3 |
| Methods | 3 | 0 | 0 |
| Types | 3 | 0 |  |

**Added constructors** : `cdnConfig` , `cdnPublicKey` , `inputMessagesFilterRoundVideo` , `inputMessagesFilterRoundVoice` , `pageBlockChannel` , `sendMessageRecordRoundAction` , `sendMessageUploadRoundAction` , `upload.cdnFile` , `upload.cdnFileReuploadNeeded` , `upload.fileCdnRedirect`

**Changed constructors**

* `dcOption` : added `cdn:flags.3?true`
* `documentAttributeVideo` : id `5910cccb` → `0ef02ce6` , added `flags:#` , added `round_message:flags.0?true`
* `user` : id `d10d979a` → `2e13f4c3` , added `lang_code:flags.22?string`

**Added methods** : `help.getCdnConfig` , `upload.getCdnFile` , `upload.reuploadCdnFile`

**Added types** : `CdnConfig` , `CdnPublicKey` , `upload.CdnFile`

## Layer 65

2017-03-31 , [telegramdesktop/tdesktop@df6972ee](https://raw.githubusercontent.com/telegramdesktop/tdesktop/df6972eeba0960de920ab733f032e3c75ad97def/Telegram/Resources/scheme.tl) , compared with layer 64

Layer 64 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 13 | 2 | 0 |
| Methods | 8 | 0 | 1 |
| Types | 5 | 1 |  |

**Added constructors** : `inputMessagesFilterPhoneCalls` , `inputPhoneCall` , `messageActionPhoneCall` , `phone.phoneCall` , `phoneCall` , `phoneCallAccepted` , `phoneCallDiscarded` , `phoneCallEmpty` , `phoneCallProtocol` , `phoneCallRequested` , `phoneCallWaiting` , `phoneConnection` , `updatePhoneCall`

**Removed constructors** : `help.appChangelog` , `help.appChangelogEmpty`

**Added methods** : `phone.acceptCall` , `phone.confirmCall` , `phone.discardCall` , `phone.getCallConfig` , `phone.receivedCall` , `phone.requestCall` , `phone.saveCallDebug` , `phone.setCallRating`

**Changed methods**

* `help.getAppChangelog` : id `b921197a` → `9010ef6f` , added `prev_app_version:string` , result from `help.AppChangelog` to `Updates`

**Added types** : `InputPhoneCall` , `PhoneCall` , `PhoneCallProtocol` , `PhoneConnection` , `phone.PhoneCall`

**Removed types** : `help.AppChangelog`

## Layer 64

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/64.json) , compared with layer 63

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 28 | 0 | 0 |
| Methods | 15 | 0 | 0 |
| Types | 19 | 0 |  |

**Added constructors** : `account.tmpPassword` , `inputMediaInvoice` , `inputPaymentCredentials` , `inputPaymentCredentialsSaved` , `inputStickerSetItem` , `inputWebDocument` , `inputWebFileLocation` , `invoice` , `keyboardButtonBuy` , `labeledPrice` , `messageActionPaymentSent` , `messageActionPaymentSentMe` , `messageMediaInvoice` , `paymentCharge` , `paymentRequestedInfo` , `paymentSavedCredentialsCard` , `payments.paymentForm` , `payments.paymentReceipt` , `payments.paymentResult` , `payments.paymentVerficationNeeded` , `payments.savedInfo` , `payments.validatedRequestedInfo` , `postAddress` , `shippingOption` , `updateBotPrecheckoutQuery` , `updateBotShippingQuery` , `upload.webFile` , `webDocument`

**Added methods** : `account.getTmpPassword` , `messages.setBotPrecheckoutResults` , `messages.setBotShippingResults` , `messages.uploadMedia` , `payments.clearSavedInfo` , `payments.getPaymentForm` , `payments.getPaymentReceipt` , `payments.getSavedInfo` , `payments.sendPaymentForm` , `payments.validateRequestedInfo` , `stickers.addStickerToSet` , `stickers.changeStickerPosition` , `stickers.createStickerSet` , `stickers.removeStickerFromSet` , `upload.getWebFile`

**Added types** : `InputPaymentCredentials` , `InputStickerSetItem` , `InputWebDocument` , `InputWebFileLocation` , `Invoice` , `LabeledPrice` , `PaymentCharge` , `PaymentRequestedInfo` , `PaymentSavedCredentials` , `PostAddress` , `ShippingOption` , `WebDocument` , `account.TmpPassword` , `payments.PaymentForm` , `payments.PaymentReceipt` , `payments.PaymentResult` , `payments.SavedInfo` , `payments.ValidatedRequestedInfo` , `upload.WebFile`

## Layer 63

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/63.json) , compared with layer 62

Layer 63 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 0 | 1 |
| Methods | 0 | 0 | 0 |
| Types | 0 | 0 |  |

**Changed constructors**

* `config` : id `3af6fb5f` → `cb601684` , added `me_url_prefix:string`

## Layer 62

2017-03-16 , [telegramdesktop/tdesktop@6ad2cd38](https://raw.githubusercontent.com/telegramdesktop/tdesktop/6ad2cd38ed6bab01a60694d698284088c38ab859/Telegram/Resources/scheme.tl) , compared with layer 61

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 5 | 0 | 0 |
| Methods | 2 | 0 | 1 |
| Types | 1 | 0 |  |

**Added constructors** : `destroy_auth_key_fail` , `destroy_auth_key_none` , `destroy_auth_key_ok` , `inputMessagesFilterPhoneCalls` , `messageActionPhoneCall`

**Added methods** : `destroy_auth_key` , `messages.reportEncryptedSpam`

**Changed methods**

* `messages.deleteMessages` : id `a5f18925` → `e58e95d2` , added `flags:#` , added `revoke:flags.0?true`

**Added types** : `DestroyAuthKeyRes`

## Layer 61

2016-12-30 , [telegramdesktop/tdesktop@85b434be](https://raw.githubusercontent.com/telegramdesktop/tdesktop/85b434bee4758ada2c9ba095faaba82bf06036db/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 60

Layer 60 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 6 | 0 | 4 |
| Methods | 3 | 0 | 1 |
| Types | 1 | 0 |  |

**Added constructors** : `phoneCallDiscardReasonBusy` , `phoneCallDiscardReasonDisconnect` , `phoneCallDiscardReasonHangup` , `phoneCallDiscardReasonMissed` , `updateDialogPinned` , `updatePinnedDialogs`

**Changed constructors**

* `config` : id `b6735d71` → `3af6fb5f` , added `pinned_dialogs_count_max:int`
* `dialog` : added `pinned:flags.2?true`
* `pageBlockAuthorDate` : id `3d5b64f2` → `baafe5e0` , `author` from `string` to `RichText`
* `pageBlockEmbed` : id `d935d8fb` → `cde200d1` , added `poster_photo_id:flags.4?long`

**Added methods** : `messages.getPinnedDialogs` , `messages.reorderPinnedDialogs` , `messages.toggleDialogPin`

**Changed methods**

* `messages.getDialogs` : id `6b47f94d` → `191ba9c5` , added `flags:#` , added `exclude_pinned:flags.0?true`

**Added types** : `PhoneCallDiscardReason`

## Layer 60

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/60.json) , compared with layer 59

Layer 60 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 3 | 0 | 1 |
| Methods | 0 | 0 | 0 |
| Types | 0 | 0 |  |

**Added constructors** : `inputPrivacyKeyPhoneCall` , `privacyKeyPhoneCall` , `sendMessageGamePlayAction`

**Changed constructors**

* `config` : id `9a6b2e2a` → `b6735d71` , added `phonecalls_enabled:flags.1?true` , added `call_receive_timeout_ms:int` , added `call_ring_timeout_ms:int` , added `call_connect_timeout_ms:int` , added `call_packet_timeout_ms:int`

## Layer 59

2016-12-30 , [telegramdesktop/tdesktop@7bb3b4d8](https://raw.githubusercontent.com/telegramdesktop/tdesktop/7bb3b4d807dc10ef2083d6a89ba0eb10095402b9/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 58

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 34 | 0 | 2 |
| Methods | 1 | 0 | 0 |
| Types | 4 | 0 |  |

**Added constructors** : `embedPostPhoto` , `embedPostVideo` , `pageBlockAuthorDate` , `pageBlockBlockquote` , `pageBlockCover` , `pageBlockDivider` , `pageBlockEmbed` , `pageBlockEmbedPost` , `pageBlockFooter` , `pageBlockHeader` , `pageBlockList` , `pageBlockParagraph` , `pageBlockPhoto` , `pageBlockPreformatted` , `pageBlockPullquote` , `pageBlockSlideshow` , `pageBlockSubheader` , `pageBlockSubtitle` , `pageBlockTitle` , `pageBlockVideo` , `pageFull` , `pagePart` , `sendMessageGamePlayAction` , `textBold` , `textConcat` , `textEmail` , `textEmpty` , `textFixed` , `textItalic` , `textPlain` , `textStrike` , `textUnderline` , `textUrl` , `webPageNotModified`

**Changed constructors**

* `userFull` : removed `phone_calls_available:flags.4?true`
* `webPage` : id `ca820ed7` → `5f07b4bc` , added `hash:int` , added `cached_page:flags.10?Page`

**Added methods** : `messages.getWebPage`

**Added types** : `EmbedPostMedia` , `Page` , `PageBlock` , `RichText`

## Layer 58

2016-12-30 , [telegramdesktop/tdesktop@a248cef1](https://raw.githubusercontent.com/telegramdesktop/tdesktop/a248cef15d2bdbc75f0045e7c3c855285159befa/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 57

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 3 | 2 | 3 |
| Methods | 3 | 0 | 3 |
| Types | 0 | 0 |  |

**Added constructors** : `messages.chatsSlice` , `updateChannelWebPage` , `updates.differenceTooLong`

**Removed constructors** : `sendMessageGamePlayAction` , `sendMessageGameStopAction`

**Changed constructors**

* `messages.botCallbackAnswer` : id `b10df1fb` → `36585ea4` , added `cache_time:int`
* `messages.botResults` : id `256709a6` → `ccd3563d` , added `cache_time:int`
* `userFull` : id `5932fc03` → `0f220f3f` , added `phone_calls_available:flags.4?true` , added `common_chats_count:int`

**Added methods** : `help.setBotUpdatesStatus` , `messages.getAllChats` , `messages.getCommonChats`

**Changed methods**

* `messages.setBotCallbackAnswer` : id `c927d44b` → `d58f130a` , added `cache_time:int`
* `updates.getChannelDifference` : id `bb32d7c0` → `03173d78` , added `flags:#` , added `force:flags.0?true`
* `updates.getDifference` : id `0a041495` → `25939651` , added `flags:#` , added `pts_total_limit:flags.0?int`

## Layer 57

2016-09-30 , [telegramdesktop/tdesktop@a18e3e56](https://raw.githubusercontent.com/telegramdesktop/tdesktop/a18e3e5616a81271a2a8a1cfbc090930292961d8/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 56

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 11 | 0 | 4 |
| Methods | 2 | 0 | 3 |
| Types | 4 | 0 |  |

**Added constructors** : `game` , `highScore` , `inputBotInlineMessageGame` , `inputBotInlineResultGame` , `inputGameID` , `inputGameShortName` , `inputMediaGame` , `messageMediaGame` , `messages.highScores` , `sendMessageGamePlayAction` , `sendMessageGameStopAction`

**Changed constructors**

* `keyboardButtonGame` : id `28fc3164` → `50f41ccf` , removed `game_title:string` , removed `game_id:int` , removed `start_param:string`
* `messageActionGameScore` : id `3a14cfa5` → `92a72876` , `game_id` from `int` to `long`
* `updateBotCallbackQuery` : id `4bf9a8a0` → `e73547e1` , added `game_short_name:flags.1?string` , removed `game_id:flags.1?int`
* `updateInlineBotCallbackQuery` : id `4f2f45d1` → `f9d27a5a` , added `game_short_name:flags.1?string` , removed `game_id:flags.1?int`

**Added methods** : `messages.getGameHighScores` , `messages.getInlineGameHighScores`

**Changed methods**

* `messages.getBotCallbackAnswer` : id `6c996518` → `810a9fec` , added `game:flags.1?true` , removed `game_id:flags.1?int`
* `messages.setGameScore` : id `dfbc7c1f` → `8ef8ecc0` , removed `game_id:int`
* `messages.setInlineGameScore` : id `54f882f1` → `15ad9f64` , removed `game_id:int`

**Added types** : `Game` , `HighScore` , `InputGame` , `messages.HighScores`

## Layer 56

2016-09-19 , [telegramdesktop/tdesktop@227aa366](https://raw.githubusercontent.com/telegramdesktop/tdesktop/227aa3662706f2d86f002dc83b237ee47b2b17ff/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 55

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 7 | 2 | 11 |
| Methods | 5 | 2 | 10 |
| Types | 2 | 1 |  |

**Added constructors** : `documentAttributeHasStickers` , `inputStickeredMediaDocument` , `inputStickeredMediaPhoto` , `keyboardButtonGame` , `maskCoords` , `messageActionGameScore` , `stickerSetMultiCovered`

**Removed constructors** : `inputPhotoCrop` , `inputPhotoCropAuto`

**Changed constructors**

* `documentAttributeSticker` : id `3a556302` → `6319d612` , added `flags:#` , added `mask:flags.1?true` , added `mask_coords:flags.0?MaskCoords`
* `inputChatPhoto` : id `b2e1bf08` → `8953ad37` , removed `crop:InputPhotoCrop`
* `inputChatUploadedPhoto` : id `94254732` → `927c55b4` , removed `crop:InputPhotoCrop`
* `inputMediaUploadedDocument` : id `1d89306d` → `d070f1e9` , added `flags:#` , added `stickers:flags.0?Vector<InputDocument>`
* `inputMediaUploadedPhoto` : id `f7aff1c0` → `630c9af1` , added `flags:#` , added `stickers:flags.0?Vector<InputDocument>`
* `inputMediaUploadedThumbDocument` : id `ad613491` → `50d88cae` , added `flags:#` , added `stickers:flags.0?Vector<InputDocument>`
* `photo` : id `cded42fe` → `9288dd29` , added `flags:#` , added `has_stickers:flags.0?true`
* `stickerSet` : added `masks:flags.3?true`
* `updateBotCallbackQuery` : id `a68c688c` → `4bf9a8a0` , added `flags:#` , added `chat_instance:long` , added `game_id:flags.1?int` , `data` from `bytes` to `flags.0?bytes`
* `updateInlineBotCallbackQuery` : id `2cbd95af` → `4f2f45d1` , added `flags:#` , added `chat_instance:long` , added `game_id:flags.1?int` , `data` from `bytes` to `flags.0?bytes`
* `updateStickerSetsOrder` : id `f0dfb451` → `0bb2d201` , added `flags:#` , added `masks:flags.0?true`

**Added methods** : `auth.dropTempAuthKeys` , `messages.getAttachedStickers` , `messages.getMaskStickers` , `messages.setGameScore` , `messages.setInlineGameScore`

**Removed methods** : `messages.getStickers` , `messages.getUnusedStickers`

**Changed methods**

* `messages.clearRecentStickers` : id `ab02e5d2` → `8999602d` , added `flags:#` , added `attached:flags.0?true`
* `messages.forwardMessages` : added `with_my_score:flags.8?true`
* `messages.getArchivedStickers` : id `906e241f` → `57f17692` , added `flags:#` , added `masks:flags.0?true`
* `messages.getBotCallbackAnswer` : id `a6e94f04` → `6c996518` , added `flags:#` , added `game_id:flags.1?int` , `data` from `bytes` to `flags.0?bytes`
* `messages.getRecentStickers` : id `99197c2c` → `5ea192c9` , added `flags:#` , added `attached:flags.0?true`
* `messages.readFeaturedStickers` : id `00e21cbb` → `5b118126` , added `id:Vector<long>`
* `messages.reorderStickerSets` : id `9fcfbc30` → `78337739` , added `flags:#` , added `masks:flags.0?true`
* `messages.saveRecentSticker` : id `348e39bf` → `392718f8` , added `flags:#` , added `attached:flags.0?true`
* `photos.updateProfilePhoto` : id `eef579a0` → `f0bb5152` , removed `crop:InputPhotoCrop`
* `photos.uploadProfilePhoto` : id `d50f9c88` → `4f32c098` , removed `caption:string` , removed `geo_point:InputGeoPoint` , removed `crop:InputPhotoCrop`

**Added types** : `InputStickeredMedia` , `MaskCoords`

**Removed types** : `InputPhotoCrop`

## Layer 55

2016-08-12 , [telegramdesktop/tdesktop@b0fdddfc](https://raw.githubusercontent.com/telegramdesktop/tdesktop/b0fdddfcf410b4ba8150b77a5314f5b566e3b5bc/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 54

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 4 | 0 | 4 |
| Methods | 1 | 1 | 0 |
| Types | 0 | 0 |  |

**Added constructors** : `inputMediaDocumentExternal` , `inputMediaPhotoExternal` , `updateConfig` , `updatePtsChanged`

**Changed constructors**

* `auth.authorization` : id `ff036af1` → `cd050916` , added `flags:#` , added `tmp_sessions:flags.0?int`
* `config` : id `f401a4bf` → `9a6b2e2a` , added `flags:#` , added `tmp_sessions:flags.0?int`
* `keyboardButtonSwitchInline` : id `ea1b7a14` → `0568a748` , added `flags:#` , added `same_peer:flags.0?true`
* `messages.botCallbackAnswer` : added `has_url:flags.3?true`

**Added methods** : `channels.getAdminedPublicChannels`

**Removed methods** : `messages.sendBroadcast`

## Layer 54

2016-07-28 , [telegramdesktop/tdesktop@5df54371](https://raw.githubusercontent.com/telegramdesktop/tdesktop/5df54371b5d847bf302bdb4eca70ab7be8bea5b3/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 53

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 10 | 0 | 7 |
| Methods | 10 | 1 | 2 |
| Types | 5 | 0 |  |

**Added constructors** : `messages.archivedStickers` , `messages.featuredStickers` , `messages.featuredStickersNotModified` , `messages.recentStickers` , `messages.recentStickersNotModified` , `messages.stickerSetInstallResultArchive` , `messages.stickerSetInstallResultSuccess` , `stickerSetCovered` , `updateReadFeaturedStickers` , `updateRecentStickers`

**Changed constructors**

* `chatInvite` : id `93e99b60` → `db74f558` , added `photo:ChatPhoto` , added `participants_count:int` , added `participants:flags.4?Vector<User>`
* `config` : id `c9411388` → `f401a4bf` , added `stickers_recent_limit:int`
* `document` : id `f9a39f4f` → `87232bc7` , added `version:int`
* `future_salts` : `salts` from `vector<futureSalt>` to `vector<future_salt>`
* `inputDocumentFileLocation` : id `4e45abe9` → `430f0724` , added `version:int`
* `messages.botCallbackAnswer` : id `1264f1c6` → `b10df1fb` , added `url:flags.2?string`
* `stickerSet` : added `archived:flags.1?true` , removed `disabled:flags.1?true`

**Added methods** : `account.confirmPhone` , `account.sendConfirmPhoneCode` , `contest.saveDeveloperInfo` , `messages.clearRecentStickers` , `messages.getArchivedStickers` , `messages.getFeaturedStickers` , `messages.getRecentStickers` , `messages.getUnusedStickers` , `messages.readFeaturedStickers` , `messages.saveRecentSticker`

**Removed methods** : `register.saveDeveloperInfo`

**Changed methods**

* `messages.installStickerSet` : id `7b30c3a6` → `c78fe460` , added `archived:Bool` , removed `disabled:Bool` , result from `Bool` to `messages.StickerSetInstallResult`
* `messages.setBotCallbackAnswer` : id `481c591a` → `c927d44b` , added `url:flags.2?string`

**Added types** : `StickerSetCovered` , `messages.ArchivedStickers` , `messages.FeaturedStickers` , `messages.RecentStickers` , `messages.StickerSetInstallResult`

## Layer 53

2016-06-14 , [telegramdesktop/tdesktop@38c29155](https://raw.githubusercontent.com/telegramdesktop/tdesktop/38c291553366b9ed1bf5cec52a2cc1bdd4b2608b/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 52

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 6 | 4 | 11 |
| Methods | 2 | 3 | 13 |
| Types | 1 | 1 |  |

**Added constructors** : `draftMessage` , `draftMessageEmpty` , `inputMessagesFilterChatPhotos` , `messageActionHistoryClear` , `updateDraftMessage` , `updateReadChannelOutbox`

**Removed constructors** : `channelMessagesFilterCollapsed` , `dialogChannel` , `messageGroup` , `updateChannelGroup`

**Changed constructors**

* `channelForbidden` : id `2d85832c` → `8537784f` , added `flags:#` , added `broadcast:flags.5?true` , added `megagroup:flags.8?true`
* `channelFull` : id `97bee562` → `c3d5512f` , added `read_outbox_max_id:int` , removed `unread_important_count:int`
* `channelMessagesFilter` : removed `important_only:flags.0?true`
* `dialog` : id `c1dd804a` → `66ffba14` , added `flags:#` , added `read_outbox_max_id:int` , added `pts:flags.0?int` , added `draft:flags.1?DraftMessage`
* `message` : removed `unread:flags.0?true`
* `messageService` : removed `unread:flags.0?true`
* `messages.channelMessages` : id `bc0f17bc` → `99262e37` , removed `collapsed:flags.0?Vector<MessageGroup>`
* `updateShortChatMessage` : removed `unread:flags.0?true`
* `updateShortMessage` : removed `unread:flags.0?true`
* `updateShortSentMessage` : removed `unread:flags.0?true`
* `updates.channelDifferenceTooLong` : id `5e167646` → `410dee07` , added `read_outbox_max_id:int` , removed `top_important_message:int` , removed `unread_important_count:int`

**Added methods** : `messages.getAllDrafts` , `messages.saveDraft`

**Removed methods** : `channels.getDialogs` , `channels.getImportantHistory` , `channels.toggleComments`

**Changed methods**

* `account.registerDevice` : id `446c712c` → `637ea878` , removed `device_model:string` , removed `system_version:string` , removed `app_version:string` , removed `app_sandbox:Bool` , removed `lang_code:string`
* `auth.sendCode` : id `ccfd70cf` → `86aef0ec` , removed `lang_code:string`
* `help.getAppChangelog` : id `5bab7fb2` → `b921197a` , removed `device_model:string` , removed `system_version:string` , removed `app_version:string` , removed `lang_code:string`
* `help.getAppUpdate` : id `c812ac7e` → `ae2de196` , removed `device_model:string` , removed `system_version:string` , removed `app_version:string` , removed `lang_code:string`
* `help.getInviteText` : id `a4a95186` → `4d392343` , removed `lang_code:string`
* `help.getTermsOfService` : id `37d78f83` → `350170f3` , removed `lang_code:string`
* `messages.deleteHistory` : id `b7c13bd9` → `1c015b09` , added `flags:#` , added `just_clear:flags.0?true`
* `messages.forwardMessages` : removed `broadcast:flags.4?true`
* `messages.getPeerDialogs` : id `19250887` → `2d9776b9` , added `peers:Vector<InputPeer>` , removed `peer:Vector<InputPeer>`
* `messages.search` : removed `important_only:flags.0?true`
* `messages.sendInlineBotResult` : added `clear_draft:flags.7?true` , removed `broadcast:flags.4?true`
* `messages.sendMedia` : added `clear_draft:flags.7?true` , removed `broadcast:flags.4?true`
* `messages.sendMessage` : added `clear_draft:flags.7?true` , removed `broadcast:flags.4?true`

**Added types** : `DraftMessage`

**Removed types** : `MessageGroup`

## Layer 52

2016-04-29 , [telegramdesktop/tdesktop@af248a67](https://raw.githubusercontent.com/telegramdesktop/tdesktop/af248a6714a112985f5c421401ccd1970815777f/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 51

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 12 | 0 | 1 |
| Methods | 3 | 0 | 0 |
| Types | 5 | 0 |  |

**Added constructors** : `contacts.topPeers` , `contacts.topPeersNotModified` , `inputMessageEntityMentionName` , `messageEntityMentionName` , `messages.peerDialogs` , `topPeer` , `topPeerCategoryBotsInline` , `topPeerCategoryBotsPM` , `topPeerCategoryChannels` , `topPeerCategoryCorrespondents` , `topPeerCategoryGroups` , `topPeerCategoryPeers`

**Changed constructors**

* `config` : id `317ceef4` → `c9411388` , added `rating_e_decay:int`

**Added methods** : `contacts.getTopPeers` , `contacts.resetTopPeerRating` , `messages.getPeerDialogs`

**Added types** : `TopPeer` , `TopPeerCategory` , `TopPeerCategoryPeers` , `contacts.TopPeers` , `messages.PeerDialogs`

## Layer 51

2016-04-08 , [telegramdesktop/tdesktop@ff839bd9](https://raw.githubusercontent.com/telegramdesktop/tdesktop/ff839bd97872117a6daffc2005a94f51e325f274/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 50

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 22 | 3 | 8 |
| Methods | 5 | 2 | 2 |
| Types | 4 | 1 |  |

**Added constructors** : `botInlineMediaResult` , `botInlineMessageMediaContact` , `botInlineMessageMediaGeo` , `botInlineMessageMediaVenue` , `inlineBotSwitchPM` , `inputBotInlineMessageID` , `inputBotInlineMessageMediaContact` , `inputBotInlineMessageMediaGeo` , `inputBotInlineMessageMediaVenue` , `inputBotInlineResultDocument` , `inputBotInlineResultPhoto` , `keyboardButtonCallback` , `keyboardButtonRequestGeoLocation` , `keyboardButtonRequestPhone` , `keyboardButtonSwitchInline` , `keyboardButtonUrl` , `messages.botCallbackAnswer` , `messages.messageEditData` , `replyInlineMarkup` , `updateBotCallbackQuery` , `updateEditMessage` , `updateInlineBotCallbackQuery`

**Removed constructors** : `botInlineMediaResultDocument` , `botInlineMediaResultPhoto` , `channels.messageEditData`

**Changed constructors**

* `botInlineMessageMediaAuto` : id `fc56e87d` → `0a74b15b` , added `flags:#` , added `reply_markup:flags.2?ReplyMarkup`
* `botInlineMessageText` : id `a56197a9` → `8c7f65e2` , added `reply_markup:flags.2?ReplyMarkup`
* `inputBotInlineMessageMediaAuto` : id `2e43e587` → `292fed13` , added `flags:#` , added `reply_markup:flags.2?ReplyMarkup`
* `inputBotInlineMessageText` : id `adf0df71` → `3dcd7a87` , added `reply_markup:flags.2?ReplyMarkup`
* `messages.botResults` : id `1170b0a3` → `256709a6` , added `switch_pm:flags.2?InlineBotSwitchPM`
* `updateBotInlineQuery` : id `c01eea08` → `54826690` , added `flags:#` , added `geo:flags.0?GeoPoint`
* `updateBotInlineSend` : id `0f69e113` → `0e48f964` , added `flags:#` , added `geo:flags.0?GeoPoint` , added `msg_id:flags.1?InputBotInlineMessageID`
* `user` : added `bot_inline_geo:flags.21?true`

**Added methods** : `messages.editInlineBotMessage` , `messages.editMessage` , `messages.getBotCallbackAnswer` , `messages.getMessageEditData` , `messages.setBotCallbackAnswer`

**Removed methods** : `channels.editMessage` , `channels.getMessageEditData`

**Changed methods**

* `messages.getInlineBotResults` : id `9324600d` → `514e999d` , added `flags:#` , added `peer:InputPeer` , added `geo_point:flags.0?InputGeoPoint`
* `messages.setInlineBotResults` : id `3f23ec12` → `eb5ea206` , added `switch_pm:flags.3?InlineBotSwitchPM`

**Added types** : `InlineBotSwitchPM` , `InputBotInlineMessageID` , `messages.BotCallbackAnswer` , `messages.MessageEditData`

**Removed types** : `channels.MessageEditData`

## Layer 50

2016-03-14 , [telegramdesktop/tdesktop@3a8824a9](https://raw.githubusercontent.com/telegramdesktop/tdesktop/3a8824a9a66dfb6866ad899d315940e6682572d2/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 49

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 7 | 2 | 1 |
| Methods | 2 | 2 | 2 |
| Types | 2 | 1 |  |

**Added constructors** : `auth.codeTypeCall` , `auth.codeTypeFlashCall` , `auth.codeTypeSms` , `auth.sentCodeTypeApp` , `auth.sentCodeTypeCall` , `auth.sentCodeTypeFlashCall` , `auth.sentCodeTypeSms`

**Removed constructors** : `account.sentChangePhoneCode` , `auth.sentAppCode`

**Changed constructors**

* `auth.sentCode` : id `efed51d9` → `5e002502` , added `flags:#` , added `type:auth.SentCodeType` , added `next_type:flags.1?auth.CodeType` , added `timeout:flags.2?int` , removed `send_call_timeout:int` , removed `is_password:Bool` , `phone_registered` from `Bool` to `flags.0?true`

**Added methods** : `auth.cancelCode` , `auth.resendCode`

**Removed methods** : `auth.sendCall` , `auth.sendSms`

**Changed methods**

* `account.sendChangePhoneCode` : id `a407a8f4` → `08e57deb` , added `flags:#` , added `allow_flashcall:flags.0?true` , added `current_number:flags.0?Bool` , result from `account.SentChangePhoneCode` to `auth.SentCode`
* `auth.sendCode` : id `768d5f4d` → `ccfd70cf` , added `flags:#` , added `allow_flashcall:flags.0?true` , added `current_number:flags.0?Bool` , removed `sms_type:int`

**Added types** : `auth.CodeType` , `auth.SentCodeType`

**Removed types** : `account.SentChangePhoneCode`

## Layer 49

2016-03-11 , [telegramdesktop/tdesktop@5cab9569](https://raw.githubusercontent.com/telegramdesktop/tdesktop/5cab9569c3fa1a8f3459679fc325fe9434e908c5/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 48

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 3 | 1 | 6 |
| Methods | 3 | 0 | 1 |
| Types | 1 | 0 |  |

**Added constructors** : `messageActionPinMessage` , `peerSettings` , `updateChannelPinnedMessage`

**Removed constructors** : `botInfoEmpty`

**Changed constructors**

* `botInfo` : id `09cf585d` → `98e81d3a` , removed `version:int` , removed `share_text:string`
* `channel` : id `4b1b7506` → `a14dca52` , added `min:flags.12?true` , `access_hash` from `long` to `flags.13?long`
* `channelFull` : id `9e341ddf` → `97bee562` , added `can_set_username:flags.6?true` , added `pinned_msg_id:flags.5?int`
* `messageService` : id `c06b9607` → `9e19a1f6` , added `reply_to_msg_id:flags.3?int`
* `updateChannelTooLong` : id `60946422` → `eb0467fb` , added `flags:#` , added `pts:flags.0?int`
* `userFull` : id `5a89ac5b` → `5932fc03` , added `flags:#` , added `about:flags.1?string` , `blocked` from `Bool` to `flags.0?true` , `profile_photo` from `Photo` to `flags.2?Photo` , `bot_info` from `BotInfo` to `flags.3?BotInfo` , parameters reordered

**Added methods** : `channels.updatePinnedMessage` , `messages.getPeerSettings` , `messages.hideReportSpam`

**Changed methods**

* `account.updateProfile` : id `f0888d68` → `78515775` , added `flags:#` , added `about:flags.2?string` , `first_name` from `string` to `flags.0?string` , `last_name` from `string` to `flags.1?string`

**Added types** : `PeerSettings`

## Layer 48

2016-02-22 , [telegramdesktop/tdesktop@2a0a3b5c](https://raw.githubusercontent.com/telegramdesktop/tdesktop/2a0a3b5cbb4562ba2338fc0ab587d99a6d409b95/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 47

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 4 | 0 | 10 |
| Methods | 4 | 0 | 4 |
| Types | 3 | 0 |  |

**Added constructors** : `channels.messageEditData` , `exportedMessageLink` , `messageFwdHeader` , `updateEditChannelMessage`

**Changed constructors**

* `channel` : added `democracy:flags.10?true` , added `signatures:flags.11?true` , removed `invites_enabled:flags.10?true`
* `config` : id `06bbc5f8` → `317ceef4` , added `edit_time_limit:int`
* `dcOption` : added `tcpo_only:flags.2?true`
* `inputPeerNotifySettings` : id `46a2ce98` → `38935eb2` , added `flags:#` , added `silent:flags.1?true` , removed `events_mask:int` , `show_previews` from `Bool` to `flags.0?true` , parameters reordered
* `message` : id `c992e15c` → `c09be45f` , added `silent:flags.13?true` , added `post:flags.14?true` , added `fwd_from:flags.2?MessageFwdHeader` , added `edit_date:flags.15?int` , removed `fwd_from_id:flags.2?Peer` , removed `fwd_date:flags.2?int`
* `messageService` : added `silent:flags.13?true` , added `post:flags.14?true`
* `peerNotifySettings` : id `8d5e11ee` → `9acda4c0` , added `flags:#` , added `silent:flags.1?true` , removed `events_mask:int` , `show_previews` from `Bool` to `flags.0?true` , parameters reordered
* `updateShortChatMessage` : id `248afa62` → `16812688` , added `silent:flags.13?true` , added `fwd_from:flags.2?MessageFwdHeader` , removed `fwd_from_id:flags.2?Peer` , removed `fwd_date:flags.2?int`
* `updateShortMessage` : id `13e4deaa` → `914fbf11` , added `silent:flags.13?true` , added `fwd_from:flags.2?MessageFwdHeader` , removed `fwd_from_id:flags.2?Peer` , removed `fwd_date:flags.2?int`
* `user` : added `min:flags.20?true`

**Added methods** : `channels.editMessage` , `channels.exportMessageLink` , `channels.getMessageEditData` , `channels.toggleSignatures`

**Changed methods**

* `messages.forwardMessages` : added `silent:flags.5?true` , added `background:flags.6?true`
* `messages.sendInlineBotResult` : added `silent:flags.5?true` , added `background:flags.6?true`
* `messages.sendMedia` : added `silent:flags.5?true` , added `background:flags.6?true`
* `messages.sendMessage` : added `silent:flags.5?true` , added `background:flags.6?true`

**Added types** : `ExportedMessageLink` , `MessageFwdHeader` , `channels.MessageEditData`

## Layer 47

2016-02-12 , [telegramdesktop/tdesktop@3579276b](https://raw.githubusercontent.com/telegramdesktop/tdesktop/3579276b49267cc5d012198a112954b93623c3af/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 46

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 9 | 0 |
| Methods | 0 | 0 | 0 |
| Types | 0 | 2 |  |

**Removed constructors** : `inputMediaUploadedThumbVideo` , `inputMediaUploadedVideo` , `inputMediaVideo` , `inputVideo` , `inputVideoEmpty` , `inputVideoFileLocation` , `messageMediaVideo` , `video` , `videoEmpty`

**Removed types** : `InputVideo` , `Video`

## Layer 46

2016-02-12 , [telegramdesktop/tdesktop@189d0e8d](https://raw.githubusercontent.com/telegramdesktop/tdesktop/189d0e8de383a22fbc4e397d87b8ff944a6e3dfb/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 45

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 5 | 12 | 3 |
| Methods | 1 | 1 | 2 |
| Types | 0 | 4 |  |

**Added constructors** : `inputMessagesFilterMusic` , `inputMessagesFilterVoice` , `inputPrivacyKeyChatInvite` , `privacyKeyChatInvite` , `updateBotInlineSend`

**Removed constructors** : `audio` , `audioEmpty` , `contactSuggested` , `contacts.suggested` , `inputAudio` , `inputAudioEmpty` , `inputAudioFileLocation` , `inputMediaAudio` , `inputMediaUploadedAudio` , `inputMessagesFilterAudio` , `inputMessagesFilterAudioDocuments` , `messageMediaAudio`

**Changed constructors**

* `account.passwordInputSettings` : id `bcfc532c` → `86916deb`
* `channel` : added `invites_enabled:flags.10?true`
* `documentAttributeAudio` : id `ded218e0` → `9852f9c6` , added `flags:#` , added `voice:flags.10?true` , added `waveform:flags.2?bytes` , `title` from `string` to `flags.0?string` , `performer` from `string` to `flags.1?string`

**Added methods** : `channels.toggleInvites`

**Removed methods** : `contacts.getSuggested`

**Changed methods**

* `channels.getImportantHistory` : id `ddb929cb` → `8f494bb2` , added `offset_date:int`
* `messages.getHistory` : id `8a8ec2da` → `afa92846` , added `offset_date:int`

**Removed types** : `Audio` , `ContactSuggested` , `InputAudio` , `contacts.Suggested`

## Layer 45

2016-01-01 , [telegramdesktop/tdesktop@82fb3f59](https://raw.githubusercontent.com/telegramdesktop/tdesktop/82fb3f590f8e327fef9a452a2caffdaa7ad31a12/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 44

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 10 | 5 | 6 |
| Methods | 3 | 2 | 0 |
| Types | 4 | 2 |  |

**Added constructors** : `botInlineMediaResultDocument` , `botInlineMediaResultPhoto` , `botInlineMessageMediaAuto` , `botInlineMessageText` , `botInlineResult` , `foundGifCached` , `inputBotInlineMessageMediaAuto` , `inputBotInlineMessageText` , `inputBotInlineResult` , `updateBotInlineQuery`

**Removed constructors** : `botContextResult` , `inputBotContextResult` , `inputMediaContextBotResult` , `updateBotContextQuery` , `webPageExternal`

**Changed constructors**

* `foundGif` : id `d579cccb` → `162ecc1f` , added `url:string` , added `thumb_url:string` , added `content_url:string` , added `content_type:string` , added `w:int` , added `h:int` , removed `webpage:WebPage`
* `message` : id `5ba66c13` → `c992e15c` , added `via_bot_id:flags.11?int`
* `messages.botResults` : id `772740b1` → `1170b0a3` , added `gallery:flags.0?true` , removed `media:flags.0?true` , `results` from `Vector<BotContextResult>` to `Vector<BotInlineResult>`
* `updateShortChatMessage` : id `cac7fdd2` → `248afa62` , added `via_bot_id:flags.11?int`
* `updateShortMessage` : id `f7d91a46` → `13e4deaa` , added `via_bot_id:flags.11?int`
* `user` : id `cb574c74` → `d10d979a` , added `bot_inline_placeholder:flags.19?string` , removed `bot_context_placeholder:flags.19?string`

**Added methods** : `messages.getInlineBotResults` , `messages.sendInlineBotResult` , `messages.setInlineBotResults`

**Removed methods** : `messages.getContextBotResults` , `messages.setContextBotResults`

**Added types** : `BotInlineMessage` , `BotInlineResult` , `InputBotInlineMessage` , `InputBotInlineResult`

**Removed types** : `BotContextResult` , `InputBotContextResult`

## Layer 44

2015-12-28 , [telegramdesktop/tdesktop@b23cd9fc](https://raw.githubusercontent.com/telegramdesktop/tdesktop/b23cd9fc11ed93d344b85a02960b2ac658244f1e/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 43

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 13 | 0 | 7 |
| Methods | 6 | 0 | 0 |
| Types | 6 | 0 |  |

**Added constructors** : `botContextResult` , `foundGif` , `inputBotContextResult` , `inputMediaContextBotResult` , `inputMediaGifExternal` , `inputMessagesFilterGif` , `messages.botResults` , `messages.foundGifs` , `messages.savedGifs` , `messages.savedGifsNotModified` , `updateBotContextQuery` , `updateSavedGifs` , `webPageExternal`

**Changed constructors**

* `channel` : id `678e9587` → `4b1b7506` , added `restricted:flags.9?true` , added `restriction_reason:flags.9?string`
* `config` : id `6cb6e65e` → `06bbc5f8` , added `saved_gifs_limit:int`
* `inputMediaDocument` : id `d184e841` → `1a77f29c` , added `caption:string`
* `inputMediaUploadedDocument` : id `ffe76b78` → `1d89306d` , added `caption:string`
* `inputMediaUploadedThumbDocument` : id `41481486` → `ad613491` , added `caption:string`
* `messageMediaDocument` : id `2fda2204` → `f3e02ea8` , added `caption:string`
* `user` : id `22e49072` → `cb574c74` , added `restricted:flags.18?true` , added `restriction_reason:flags.18?string` , added `bot_context_placeholder:flags.19?string`

**Added methods** : `messages.getContextBotResults` , `messages.getDocumentByHash` , `messages.getSavedGifs` , `messages.saveGif` , `messages.searchGifs` , `messages.setContextBotResults`

**Added types** : `BotContextResult` , `FoundGif` , `InputBotContextResult` , `messages.BotResults` , `messages.FoundGifs` , `messages.SavedGifs`

## Layer 43

2015-12-02 , [telegramdesktop/tdesktop@ed3601f8](https://raw.githubusercontent.com/telegramdesktop/tdesktop/ed3601f8839077635cf55d1681706b27056edf1c/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 42

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 8 | 0 | 1 |
| Methods | 3 | 0 | 1 |
| Types | 2 | 0 |  |

**Added constructors** : `help.termsOfService` , `inputReportReasonOther` , `inputReportReasonPornography` , `inputReportReasonSpam` , `inputReportReasonViolence` , `updateNewStickerSet` , `updateStickerSets` , `updateStickerSetsOrder`

**Changed constructors**

* `messages.allStickers` : id `d51dafdb` → `edfd405f` , `hash` from `string` to `int`

**Added methods** : `account.reportPeer` , `help.getTermsOfService` , `messages.reorderStickerSets`

**Changed methods**

* `messages.getAllStickers` : id `aa3bc868` → `1c9618b1` , `hash` from `string` to `int`

**Added types** : `ReportReason` , `help.TermsOfService`

## Layer 42

2015-11-19 , [telegramdesktop/tdesktop@583c0e59](https://raw.githubusercontent.com/telegramdesktop/tdesktop/583c0e590459f78508cfc2f793f3db03b80a215b/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 41

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 0 | 1 |
| Methods | 0 | 0 | 2 |
| Types | 0 | 0 |  |

**Changed constructors**

* `channelMessagesFilter` : added `exclude_new_messages:flags.1?true`

**Changed methods**

* `channels.editAdmin` : id `52b16962` → `eb7611d0` , result from `Bool` to `Updates`
* `messages.getDialogs` : id `859b3d3c` → `6b47f94d` , added `offset_date:int` , added `offset_id:int` , added `offset_peer:InputPeer` , removed `offset:int`

## Layer 41

2015-11-13 , [telegramdesktop/tdesktop@497602f4](https://raw.githubusercontent.com/telegramdesktop/tdesktop/497602f47ef0ba1878b824fd8c5cbebddcd2765f/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 40

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 3 | 0 | 6 |
| Methods | 2 | 0 | 2 |
| Types | 0 | 0 |  |

**Added constructors** : `channelParticipantsBots` , `messageActionChannelMigrateFrom` , `messageActionChatMigrateTo`

**Changed constructors**

* `channel` : added `megagroup:flags.8?true`
* `channelFull` : id `fab31aa3` → `9e341ddf` , added `bot_info:Vector<BotInfo>` , added `migrated_from_chat_id:flags.4?int` , added `migrated_from_max_id:flags.4?int`
* `chat` : id `7312bc48` → `d91cdd54` , added `deactivated:flags.5?true` , added `migrated_to:flags.6?InputChannel`
* `chatInvite` : added `megagroup:flags.3?true`
* `config` : id `4e32b894` → `6cb6e65e` , added `megagroup_size_max:int` , removed `broadcast_size_max:int`
* `messageActionChatAddUser` : id `5e3cfc4b` → `488a7337` , added `users:Vector<int>` , removed `user_id:int`

**Added methods** : `messages.migrateChat` , `messages.searchGlobal`

**Changed methods**

* `channels.createChannel` : id `5521d844` → `f4893d7f` , added `megagroup:flags.1?true` , removed `users:Vector<InputUser>`
* `messages.startBot` : id `1b3e0ffc` → `e6df7378` , added `peer:InputPeer` , removed `chat_id:int`

## Layer 40

2015-10-29 , [telegramdesktop/tdesktop@69f6a1ee](https://raw.githubusercontent.com/telegramdesktop/tdesktop/69f6a1ee79bbd4582c58e5d288d5b5e65da7c11b/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 39

Layer 39 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 4 | 0 | 1 |
| Methods | 2 | 0 | 2 |
| Types | 0 | 0 |  |

**Added constructors** : `chatParticipantAdmin` , `chatParticipantCreator` , `updateChatAdmins` , `updateChatParticipantAdmin`

**Changed constructors**

* `chatParticipants` : id `7841b415` → `3f460fed` , removed `admin_id:int`

**Added methods** : `messages.editChatAdmin` , `messages.toggleChatAdmins`

**Changed methods**

* `messages.deleteHistory` : id `f4f8fb61` → `b7c13bd9` , added `max_id:int` , removed `offset:int`
* `messages.readHistory` : id `b04f2510` → `0e306d3a` , removed `offset:int` , result from `messages.AffectedHistory` to `messages.AffectedMessages`

## Layer 39

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/39.json) , compared with layer 38

Layer 39 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

No declaration changed

## Layer 38

2015-09-21 , [telegramdesktop/tdesktop@72d0271e](https://raw.githubusercontent.com/telegramdesktop/tdesktop/72d0271e4d0a6b8243d0bd7f46085ec1c8bb8700/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 37

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 40 | 1 | 8 |
| Methods | 27 | 0 | 5 |
| Types | 11 | 1 |  |

**Added constructors** : `channel` , `channelForbidden` , `channelFull` , `channelMessagesFilter` , `channelMessagesFilterCollapsed` , `channelMessagesFilterEmpty` , `channelParticipant` , `channelParticipantCreator` , `channelParticipantEditor` , `channelParticipantKicked` , `channelParticipantModerator` , `channelParticipantSelf` , `channelParticipantsAdmins` , `channelParticipantsKicked` , `channelParticipantsRecent` , `channelRoleEditor` , `channelRoleEmpty` , `channelRoleModerator` , `channels.channelParticipant` , `channels.channelParticipants` , `contacts.resolvedPeer` , `dialogChannel` , `inputChannel` , `inputChannelEmpty` , `inputPeerChannel` , `messageActionChannelCreate` , `messageGroup` , `messageRange` , `messages.channelMessages` , `peerChannel` , `updateChannel` , `updateChannelGroup` , `updateChannelMessageViews` , `updateChannelTooLong` , `updateDeleteChannelMessages` , `updateNewChannelMessage` , `updateReadChannelInbox` , `updates.channelDifference` , `updates.channelDifferenceEmpty` , `updates.channelDifferenceTooLong`

**Removed constructors** : `contactFound`

**Changed constructors**

* `chat` : id `6e9c9bc7` → `7312bc48` , added `flags:#` , removed `left:Bool`
* `chatForbidden` : id `fb0ccc41` → `07328bdb` , removed `date:int`
* `chatInvite` : id `ce917dcd` → `93e99b60` , added `flags:#`
* `contacts.found` : id `0566000e` → `1aa1f784` , added `chats:Vector<Chat>` , `results` from `Vector<ContactFound>` to `Vector<Peer>`
* `message` : id `2bebfa86` → `5ba66c13` , added `views:flags.10?int` , `from_id` from `int` to `flags.8?int` , `fwd_from_id` from `flags.2?int` to `flags.2?Peer`
* `messageService` : id `1d86f70e` → `c06b9607` , `flags` from `int` to `#` , `from_id` from `int` to `flags.8?int`
* `updateShortChatMessage` : id `f9409b3d` → `cac7fdd2` , `fwd_from_id` from `flags.2?int` to `flags.2?Peer`
* `updateShortMessage` : id `3f32d858` → `f7d91a46` , `fwd_from_id` from `flags.2?int` to `flags.2?Peer`

**Added methods** : `channels.checkUsername` , `channels.createChannel` , `channels.deleteChannel` , `channels.deleteMessages` , `channels.deleteUserHistory` , `channels.editAbout` , `channels.editAdmin` , `channels.editPhoto` , `channels.editTitle` , `channels.exportInvite` , `channels.getChannels` , `channels.getDialogs` , `channels.getFullChannel` , `channels.getImportantHistory` , `channels.getMessages` , `channels.getParticipant` , `channels.getParticipants` , `channels.inviteToChannel` , `channels.joinChannel` , `channels.kickFromChannel` , `channels.leaveChannel` , `channels.readHistory` , `channels.reportSpam` , `channels.toggleComments` , `channels.updateUsername` , `messages.getMessagesViews` , `updates.getChannelDifference`

**Changed methods**

* `contacts.resolveUsername` : id `0bf0131c` → `f93ccba3` , result from `User` to `contacts.ResolvedPeer`
* `messages.forwardMessages` : id `55e1728d` → `708e0195` , added `flags:#` , added `from_peer:InputPeer` , added `to_peer:InputPeer` , removed `peer:InputPeer`
* `messages.getDialogs` : id `eccf1df6` → `859b3d3c` , removed `max_id:int`
* `messages.getHistory` : id `92a1df2f` → `8a8ec2da` , added `offset_id:int` , added `add_offset:int` , added `min_id:int` , removed `offset:int` , parameters reordered
* `messages.search` : id `07e9f2ab` → `d4569248` , added `flags:#`

**Added types** : `ChannelMessagesFilter` , `ChannelParticipant` , `ChannelParticipantRole` , `ChannelParticipantsFilter` , `InputChannel` , `MessageGroup` , `MessageRange` , `channels.ChannelParticipant` , `channels.ChannelParticipants` , `contacts.ResolvedPeer` , `updates.ChannelDifference`

**Removed types** : `ContactFound`

## Layer 37

2015-09-10 , [telegramdesktop/tdesktop@7bc27ba0](https://raw.githubusercontent.com/telegramdesktop/tdesktop/7bc27ba0bf20a7430b77f41155b88d1d3da76317/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 36

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 0 | 3 |
| Methods | 1 | 0 | 0 |
| Types | 0 | 0 |  |

**Changed constructors**

* `chatParticipantsForbidden` : id `0fd2bb8a` → `fc900c2b` , added `flags:#` , added `self_participant:flags.0?ChatParticipant`
* `updateChatParticipantAdd` : id `3a0eeb22` → `ea4b0e5c` , added `date:int`
* `updateWebPage` : id `2cc36971` → `7f891213` , added `pts:int` , added `pts_count:int`

**Added methods** : `messages.reportSpam`

## Layer 36

2015-08-30 , [telegramdesktop/tdesktop@84436a34](https://raw.githubusercontent.com/telegramdesktop/tdesktop/84436a34b02a0c9453a86d2b4fc5f81f77b27dc6/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 35

Layer 35 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 2 | 3 |
| Methods | 0 | 0 | 1 |
| Types | 0 | 1 |  |

**Added constructors** : `updateShortSentMessage`

**Removed constructors** : `messages.sentMessage` , `messages.sentMessageLink`

**Changed constructors**

* `inputMediaUploadedThumbVideo` : id `96fb97dc` → `7780ddf9` , added `mime_type:string`
* `inputMediaUploadedVideo` : id `e13fd4bc` → `82713fdf` , added `mime_type:string`
* `message` : id `f07814c8` → `2bebfa86` , `media` from `MessageMedia` to `flags.9?MessageMedia`

**Changed methods**

* `messages.sendMessage` : id `0df12390` → `fa88427a` , added `broadcast:flags.4?true` , result from `messages.SentMessage` to `Updates`

**Removed types** : `messages.SentMessage`

## Layer 35

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/35.json) , compared with layer 34

Layer 35 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 0 | 1 |
| Methods | 0 | 0 | 0 |
| Types | 0 | 0 |  |

**Changed constructors**

* `webPage` : id `a31ea0b5` → `ca820ed7` , added `document:flags.9?Document`

## Layer 34

2015-08-14 , [telegramdesktop/tdesktop@a95822b2](https://raw.githubusercontent.com/telegramdesktop/tdesktop/a95822b2eceaa2818d231c8c47e6badc86403dad/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 33

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 11 | 1 | 4 |
| Methods | 0 | 0 | 1 |
| Types | 1 | 1 |  |

**Added constructors** : `messageEntityBold` , `messageEntityBotCommand` , `messageEntityCode` , `messageEntityEmail` , `messageEntityHashtag` , `messageEntityItalic` , `messageEntityMention` , `messageEntityPre` , `messageEntityTextUrl` , `messageEntityUnknown` , `messageEntityUrl`

**Removed constructors** : `messages.messageEmpty`

**Changed constructors**

* `message` : id `c3060325` → `f07814c8` , added `entities:flags.7?Vector<MessageEntity>`
* `messages.sentMessage` : id `4c3d47f3` → `8a99d8e0` , added `entities:Vector<MessageEntity>`
* `updateShortChatMessage` : id `52238b3c` → `f9409b3d` , added `entities:flags.7?Vector<MessageEntity>`
* `updateShortMessage` : id `ed5c2127` → `3f32d858` , added `entities:flags.7?Vector<MessageEntity>`

**Changed methods**

* `messages.sendMessage` : id `fc55e6b5` → `0df12390` , added `entities:flags.3?Vector<MessageEntity>`

**Added types** : `MessageEntity`

**Removed types** : `messages.Message`

## Layer 33

2015-08-12 , [telegramdesktop/tdesktop@85111815](https://raw.githubusercontent.com/telegramdesktop/tdesktop/8511181508d19eab5aea77c88d6f28670f68b482/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 32

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 5 | 4 | 3 |
| Methods | 1 | 0 | 1 |
| Types | 1 | 0 |  |

**Added constructors** : `help.appChangelog` , `help.appChangelogEmpty` , `inputMessagesFilterUrl` , `inputPeerUser` , `inputUser`

**Removed constructors** : `inputPeerContact` , `inputPeerForeign` , `inputUserContact` , `inputUserForeign`

**Changed constructors**

* `audio` : id `c7ac6496` → `f9e35055` , removed `user_id:int`
* `photo` : id `c3838076` → `cded42fe` , removed `user_id:int` , removed `geo:GeoPoint`
* `video` : id `ee9f4a4d` → `f72887d3` , added `mime_type:string` , removed `user_id:int`

**Added methods** : `help.getAppChangelog`

**Changed methods**

* `photos.getUserPhotos` : id `b7ee553c` → `91cd32a8` , `max_id` from `int` to `long`

**Added types** : `help.AppChangelog`

## Layer 32

2015-06-28 , [telegramdesktop/tdesktop@405dfbeb](https://raw.githubusercontent.com/telegramdesktop/tdesktop/405dfbebaeb635470941e90d46ded9a13a6388ff/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 31

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 0 | 3 |
| Methods | 0 | 0 | 1 |
| Types | 0 | 0 |  |

**Changed constructors**

* `documentAttributeAudio` : id `051448e5` → `ded218e0` , added `title:string` , added `performer:string`
* `messages.allStickers` : id `5ce352ec` → `d51dafdb` , removed `packs:Vector<StickerPack>` , removed `documents:Vector<Document>`
* `stickerSet` : id `a7a43b17` → `cd303b41` , added `flags:#` , added `count:int` , added `hash:int`

**Changed methods**

* `messages.installStickerSet` : id `efbbfae9` → `7b30c3a6` , added `disabled:Bool`

## Layer 31

2015-06-22 , [telegramdesktop/tdesktop@607169cb](https://raw.githubusercontent.com/telegramdesktop/tdesktop/607169cbda9fbe6f2c79413309306ee88854c6f1/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 30

Layer 30 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 9 | 5 | 4 |
| Methods | 1 | 0 | 2 |
| Types | 5 | 0 |  |

**Added constructors** : `botCommand` , `botInfo` , `botInfoEmpty` , `keyboardButton` , `keyboardButtonRow` , `replyKeyboardForceReply` , `replyKeyboardHide` , `replyKeyboardMarkup` , `user`

**Removed constructors** : `userContact` , `userDeleted` , `userForeign` , `userRequest` , `userSelf`

**Changed constructors**

* `auth.authorization` : id `f6b673a4` → `ff036af1` , removed `expires:int`
* `chatFull` : id `cade0791` → `2e02a614` , added `bot_info:Vector<BotInfo>`
* `message` : id `a7ab1991` → `c3060325` , added `media_unread:flags.5?true` , added `reply_markup:flags.6?ReplyMarkup`
* `userFull` : id `771095da` → `5a89ac5b` , added `bot_info:BotInfo` , removed `real_first_name:string` , removed `real_last_name:string`

**Added methods** : `messages.startBot`

**Changed methods**

* `messages.sendMedia` : id `2d7923b1` → `c8f16791` , added `broadcast:flags.4?true` , added `reply_markup:flags.2?ReplyMarkup`
* `messages.sendMessage` : id `9add8f26` → `fc55e6b5` , added `reply_markup:flags.2?ReplyMarkup`

**Added types** : `BotCommand` , `BotInfo` , `KeyboardButton` , `KeyboardButtonRow` , `ReplyMarkup`

## Layer 30

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/30.json) , compared with layer 29

Layer 30 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 0 | 1 |
| Methods | 0 | 0 | 0 |
| Types | 0 | 0 |  |

**Changed constructors**

* `dcOption` : id `2ec2a43c` → `05d8c6cc` , added `flags:#` , added `ipv6:flags.0?true` , added `media_only:flags.1?true` , removed `hostname:string`

## Layer 29

2015-05-11 , [telegramdesktop/tdesktop@cfb0de69](https://raw.githubusercontent.com/telegramdesktop/tdesktop/cfb0de69f0c0a57b29b56a48f92bad672576b948/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 28

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 5 | 0 | 2 |
| Methods | 3 | 0 | 0 |
| Types | 3 | 0 |  |

**Added constructors** : `inputStickerSetEmpty` , `inputStickerSetID` , `inputStickerSetShortName` , `messages.stickerSet` , `stickerSet`

**Changed constructors**

* `documentAttributeSticker` : id `994c9882` → `3a556302` , added `stickerset:InputStickerSet`
* `messages.allStickers` : id `dcef3102` → `5ce352ec` , added `sets:Vector<StickerSet>`

**Added methods** : `messages.getStickerSet` , `messages.installStickerSet` , `messages.uninstallStickerSet`

**Added types** : `InputStickerSet` , `StickerSet` , `messages.StickerSet`

## Layer 28

2015-04-30 , [telegramdesktop/tdesktop@fb32c5bc](https://raw.githubusercontent.com/telegramdesktop/tdesktop/fb32c5bcd1d70f90529b5b22ea6bbcdc2ae83a30/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 27

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 9 | 1 | 15 |
| Methods | 4 | 0 | 1 |
| Types | 3 | 0 |  |

**Added constructors** : `chatInvite` , `chatInviteAlready` , `chatInviteEmpty` , `chatInviteExported` , `inputMediaVenue` , `messageActionChatJoinedByLink` , `messageMediaVenue` , `receivedNotifyMessage` , `updateReadMessagesContents`

**Removed constructors** : `updateReadMessages`

**Changed constructors**

* `chatFull` : id `630e61be` → `cade0791` , added `exported_invite:ExportedChatInvite`
* `config` : id `68bac247` → `4e32b894` , added `push_chat_period_ms:int` , added `push_chat_limit:int`
* `inputMediaPhoto` : id `8f2ab2ec` → `e9bfb4f3` , added `caption:string`
* `inputMediaUploadedPhoto` : id `2dc53a7d` → `f7aff1c0` , added `caption:string`
* `inputMediaUploadedThumbVideo` : id `9912dabf` → `96fb97dc` , added `caption:string` , removed `mime_type:string`
* `inputMediaUploadedVideo` : id `133ad6f6` → `e13fd4bc` , added `caption:string` , removed `mime_type:string`
* `inputMediaVideo` : id `7f023ae6` → `936a4ebd` , added `caption:string`
* `messageMediaPhoto` : id `c8c45a2a` → `3d8ce53d` , added `caption:string`
* `messageMediaVideo` : id `a2d24290` → `5bcf1675` , added `caption:string`
* `photo` : id `22b56751` → `c3838076` , removed `caption:string`
* `sendMessageUploadAudioAction` : id `e6ac8a6f` → `f351d7ab` , added `progress:int`
* `sendMessageUploadDocumentAction` : id `8faee98e` → `aa0cd9e4` , added `progress:int`
* `sendMessageUploadPhotoAction` : id `990a3c1a` → `d1d34a26` , added `progress:int`
* `sendMessageUploadVideoAction` : id `92042ff7` → `e9763aec` , added `progress:int`
* `video` : id `388fa391` → `ee9f4a4d` , removed `caption:string` , removed `mime_type:string`

**Added methods** : `invokeWithoutUpdates` , `messages.checkChatInvite` , `messages.exportChatInvite` , `messages.importChatInvite`

**Changed methods**

* `messages.receivedMessages` : id `28abcb68` → `05a954c0` , result from `Vector<int>` to `Vector<ReceivedNotifyMessage>`

**Added types** : `ChatInvite` , `ExportedChatInvite` , `ReceivedNotifyMessage`

## Layer 27

2015-04-07 , [telegramdesktop/tdesktop@9ede565a](https://raw.githubusercontent.com/telegramdesktop/tdesktop/9ede565a005311f54f77eb1c63d72aa03527d22a/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 26

Layer 26 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 5 | 0 | 0 |
| Methods | 6 | 0 | 0 |
| Types | 4 | 0 |  |

**Added constructors** : `account.noPassword` , `account.password` , `account.passwordInputSettings` , `account.passwordSettings` , `auth.passwordRecovery`

**Added methods** : `account.getPassword` , `account.getPasswordSettings` , `account.updatePasswordSettings` , `auth.checkPassword` , `auth.recoverPassword` , `auth.requestPasswordRecovery`

**Added types** : `account.Password` , `account.PasswordInputSettings` , `account.PasswordSettings` , `auth.PasswordRecovery`

## Layer 26

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/26.json) , compared with layer 25

Layer 26 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 7 | 4 | 3 |
| Methods | 3 | 0 | 8 |
| Types | 3 | 2 |  |

**Added constructors** : `account.authorizations` , `authorization` , `messageMediaWebPage` , `updateWebPage` , `webPage` , `webPageEmpty` , `webPagePending`

**Removed constructors** : `messages.statedMessage` , `messages.statedMessageLink` , `messages.statedMessages` , `messages.statedMessagesLinks`

**Changed constructors**

* `config` : id `3e6f732a` → `68bac247` , added `forwarded_count_max:int`
* `messages.sentMessage` : id `900eac40` → `4c3d47f3` , added `media:MessageMedia`
* `messages.sentMessageLink` : id `e923400d` → `35a1a663` , added `media:MessageMedia`

**Added methods** : `account.getAuthorizations` , `account.resetAuthorization` , `messages.getWebPagePreview`

**Changed methods**

* `messages.addChatUser` : id `2ee9ee9e` → `f9a0aa09` , result from `messages.StatedMessage` to `Updates`
* `messages.createChat` : id `419d9aee` → `09cb126e` , result from `messages.StatedMessage` to `Updates`
* `messages.deleteChatUser` : id `c3c5cd23` → `e0611f16` , result from `messages.StatedMessage` to `Updates`
* `messages.editChatPhoto` : id `d881821d` → `ca4c79d8` , result from `messages.StatedMessage` to `Updates`
* `messages.editChatTitle` : id `b4bc68b5` → `dc452855` , result from `messages.StatedMessage` to `Updates`
* `messages.forwardMessages` : id `ded42045` → `55e1728d` , result from `messages.StatedMessages` to `Updates`
* `messages.sendMedia` : id `fcee7fc0` → `2d7923b1` , added `flags:#` , `reply_to_msg_id` from `int` to `flags.0?int` , result from `messages.StatedMessage` to `Updates`
* `messages.sendMessage` : id `1ca852a1` → `9add8f26` , added `flags:#` , added `no_webpage:flags.1?true` , `reply_to_msg_id` from `int` to `flags.0?int`

**Added types** : `Authorization` , `WebPage` , `account.Authorizations`

**Removed types** : `messages.StatedMessage` , `messages.StatedMessages`

## Layer 25

2015-03-19 , [telegramdesktop/tdesktop@1f7e39e1](https://raw.githubusercontent.com/telegramdesktop/tdesktop/1f7e39e184e0df2097bd42f772c4f58343c57980/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 24

Layer 24 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 1 | 4 |
| Methods | 0 | 0 | 2 |
| Types | 0 | 0 |  |

**Removed constructors** : `messageForwarded`

**Changed constructors**

* `documentAttributeSticker` : id `fb0a5727` → `994c9882` , added `alt:string`
* `message` : id `567699b3` → `a7ab1991` , added `unread:flags.0?true` , added `out:flags.1?true` , added `mentioned:flags.4?true` , added `fwd_from_id:flags.2?int` , added `fwd_date:flags.2?int` , added `reply_to_msg_id:flags.3?int` , `flags` from `int` to `#`
* `updateShortChatMessage` : id `20e85ded` → `52238b3c` , added `flags:#` , added `unread:flags.0?true` , added `out:flags.1?true` , added `mentioned:flags.4?true` , added `fwd_from_id:flags.2?int` , added `fwd_date:flags.2?int` , added `reply_to_msg_id:flags.3?int`
* `updateShortMessage` : id `b87da3b1` → `ed5c2127` , added `flags:#` , added `unread:flags.0?true` , added `out:flags.1?true` , added `mentioned:flags.4?true` , added `user_id:int` , added `fwd_from_id:flags.2?int` , added `fwd_date:flags.2?int` , added `reply_to_msg_id:flags.3?int` , removed `from_id:int`

**Changed methods**

* `messages.sendMedia` : id `a3c85d76` → `fcee7fc0` , added `reply_to_msg_id:int`
* `messages.sendMessage` : id `4cde0aab` → `1ca852a1` , added `reply_to_msg_id:int`

## Layer 24

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/24.json) , compared with layer 23

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 8 | 6 | 19 |
| Methods | 1 | 0 | 4 |
| Types | 2 | 2 |  |

**Added constructors** : `contactLinkContact` , `contactLinkHasPhone` , `contactLinkNone` , `contactLinkUnknown` , `messageMediaUnsupported` , `messages.affectedMessages` , `updateReadHistoryInbox` , `updateReadHistoryOutbox`

**Removed constructors** : `contacts.foreignLinkMutual` , `contacts.foreignLinkRequested` , `contacts.foreignLinkUnknown` , `contacts.myLinkContact` , `contacts.myLinkEmpty` , `contacts.myLinkRequested`

**Changed constructors**

* `auth.checkedPhone` : id `e300cc3b` → `811ea28e` , removed `phone_invited:Bool`
* `config` : id `7dae33e0` → `3e6f732a` , added `online_update_period_ms:int` , added `offline_blur_timeout_ms:int` , added `offline_idle_timeout_ms:int` , added `online_cloud_timeout_ms:int` , added `notify_cloud_delay_ms:int` , added `notify_default_delay_ms:int` , parameters reordered
* `contacts.link` : id `eccd1d55` → `3ace484c` , `my_link` from `contacts.MyLink` to `ContactLink` , `foreign_link` from `contacts.ForeignLink` to `ContactLink`
* `dialog` : id `ab3a99ac` → `c1dd804a` , added `read_inbox_max_id:int`
* `messages.affectedHistory` : id `b7de36f2` → `b45c69d1` , added `pts_count:int` , removed `seq:int`
* `messages.chats` : id `8150cbd8` → `64ff9fd5` , removed `users:Vector<User>`
* `messages.sentMessage` : id `d1f4d35c` → `900eac40` , added `pts_count:int` , removed `seq:int`
* `messages.sentMessageLink` : id `e9db4a3f` → `e923400d` , added `pts_count:int` , parameters reordered
* `messages.statedMessage` : id `d07ae726` → `96240c6a` , added `pts_count:int` , removed `seq:int`
* `messages.statedMessageLink` : id `a9af2881` → `0948a288` , added `pts_count:int` , parameters reordered
* `messages.statedMessages` : id `969478bb` → `07d84b48` , added `pts_count:int` , removed `seq:int`
* `messages.statedMessagesLinks` : id `3e74f5c6` → `51be5d19` , added `pts_count:int` , parameters reordered
* `updateContactLink` : id `51a48a9a` → `9d2e67c5` , `my_link` from `contacts.MyLink` to `ContactLink` , `foreign_link` from `contacts.ForeignLink` to `ContactLink`
* `updateDeleteMessages` : id `a92bfe26` → `a20db0e5` , added `pts_count:int`
* `updateNewMessage` : id `013abdb3` → `1f2b0afd` , added `pts_count:int`
* `updateReadMessages` : id `c6649e31` → `2e5ab668` , added `pts_count:int`
* `updateShortChatMessage` : id `2b2fbd4e` → `20e85ded` , added `pts_count:int` , removed `seq:int`
* `updateShortMessage` : id `d3f45784` → `b87da3b1` , added `pts_count:int` , removed `seq:int`
* `userSelf` : id `7007b451` → `1c60e608` , removed `inactive:Bool`

**Added methods** : `auth.importBotAuthorization`

**Changed methods**

* `messages.deleteMessages` : id `14f2dd0a` → `a5f18925` , result from `Vector<int>` to `messages.AffectedMessages`
* `messages.forwardMessages` : id `514cd10f` → `ded42045` , added `random_id:Vector<long>`
* `messages.readHistory` : id `eed884c6` → `b04f2510` , removed `read_contents:Bool`
* `messages.readMessageContents` : id `354b5bc2` → `36a73f77` , result from `Vector<int>` to `messages.AffectedMessages`

**Added types** : `ContactLink` , `messages.AffectedMessages`

**Removed types** : `contacts.ForeignLink` , `contacts.MyLink`

## Layer 23

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/23.json) , compared with layer 22

Layer 23 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 0 | 1 |
| Methods | 0 | 0 | 0 |
| Types | 1 | 0 |  |

**Added constructors** : `disabledFeature`

**Changed constructors**

* `config` : id `2e54dd74` → `7dae33e0` , added `expires:int` , added `chat_big_size:int` , added `disabled_features:Vector<DisabledFeature>`

**Added types** : `DisabledFeature`

## Layer 22

2015-01-02 , [telegramdesktop/tdesktop@091bba0f](https://raw.githubusercontent.com/telegramdesktop/tdesktop/091bba0fc57d565538e474fcd10da043431d07fc/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 21

Layer 21 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 11 | 0 | 3 |
| Methods | 3 | 0 | 0 |
| Types | 4 | 0 |  |

**Added constructors** : `documentAttributeAnimated` , `documentAttributeAudio` , `documentAttributeFilename` , `documentAttributeImageSize` , `documentAttributeSticker` , `documentAttributeVideo` , `messages.allStickers` , `messages.allStickersNotModified` , `messages.stickers` , `messages.stickersNotModified` , `stickerPack`

**Changed constructors**

* `document` : id `9efc6326` → `f9a39f4f` , added `attributes:Vector<DocumentAttribute>` , removed `user_id:int` , removed `file_name:string`
* `inputMediaUploadedDocument` : id `34e794bd` → `ffe76b78` , added `attributes:Vector<DocumentAttribute>` , removed `file_name:string`
* `inputMediaUploadedThumbDocument` : id `3e46de5d` → `41481486` , added `attributes:Vector<DocumentAttribute>` , removed `file_name:string`

**Added methods** : `account.updateDeviceLocked` , `messages.getAllStickers` , `messages.getStickers`

**Added types** : `DocumentAttribute` , `StickerPack` , `messages.AllStickers` , `messages.Stickers`

## Layer 21

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/21.json) , compared with layer 20

Layer 21 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

No declaration changed

## Layer 20

2014-12-03 , [telegramdesktop/tdesktop@27de201b](https://raw.githubusercontent.com/telegramdesktop/tdesktop/27de201bda4457860fd922f4213c7b340bad05c4/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 19

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 2 | 0 | 0 |
| Methods | 3 | 0 | 0 |
| Types | 1 | 0 |  |

**Added constructors** : `account.sentChangePhoneCode` , `updateUserPhone`

**Added methods** : `account.changePhone` , `account.sendChangePhoneCode` , `contacts.resolveUsername`

**Added types** : `account.SentChangePhoneCode`

## Layer 19

2014-11-15 , [telegramdesktop/tdesktop@868b9843](https://raw.githubusercontent.com/telegramdesktop/tdesktop/868b9843b03c5eaa1b93c5a32f4a38ca93649d95/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 18

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 20 | 0 | 1 |
| Methods | 5 | 0 | 0 |
| Types | 6 | 0 |  |

**Added constructors** : `account.privacyRules` , `accountDaysTTL` , `inputPrivacyKeyStatusTimestamp` , `inputPrivacyValueAllowAll` , `inputPrivacyValueAllowContacts` , `inputPrivacyValueAllowUsers` , `inputPrivacyValueDisallowAll` , `inputPrivacyValueDisallowContacts` , `inputPrivacyValueDisallowUsers` , `privacyKeyStatusTimestamp` , `privacyValueAllowAll` , `privacyValueAllowContacts` , `privacyValueAllowUsers` , `privacyValueDisallowAll` , `privacyValueDisallowContacts` , `privacyValueDisallowUsers` , `updatePrivacy` , `userStatusLastMonth` , `userStatusLastWeek` , `userStatusRecently`

**Changed constructors**

* `contactStatus` : id `aa77b873` → `d3680c61` , added `status:UserStatus` , removed `expires:int`

**Added methods** : `account.deleteAccount` , `account.getAccountTTL` , `account.getPrivacy` , `account.setAccountTTL` , `account.setPrivacy`

**Added types** : `AccountDaysTTL` , `InputPrivacyKey` , `InputPrivacyRule` , `PrivacyKey` , `PrivacyRule` , `account.PrivacyRules`

## Layer 18

2014-10-22 , [telegramdesktop/tdesktop@30ae0730](https://raw.githubusercontent.com/telegramdesktop/tdesktop/30ae07308075d119b21060697231f99cbef8f89c/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 17

Layer 17 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 3 | 0 | 6 |
| Methods | 4 | 1 | 0 |
| Types | 2 | 0 |  |

**Added constructors** : `contactFound` , `contacts.found` , `updateServiceNotification`

**Changed constructors**

* `updateUserName` : id `da22d9ad` → `a7332b73` , added `username:string`
* `userContact` : id `f2fb8319` → `cab35e18` , added `username:string`
* `userDeleted` : id `b29ad7cc` → `d6016d7a` , added `username:string`
* `userForeign` : id `5214c89d` → `075cf7a8` , added `username:string`
* `userRequest` : id `22e8ceb0` → `d9ccc4ef` , added `username:string`
* `userSelf` : id `720535ec` → `7007b451` , added `username:string`

**Added methods** : `account.checkUsername` , `account.updateUsername` , `contacts.search` , `invokeWithLayer18`

**Removed methods** : `invokeWithLayer17`

**Added types** : `ContactFound` , `contacts.Found`

## Layer 17

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/17.json) , compared with layer 16

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 10 | 0 | 5 |
| Methods | 2 | 1 | 2 |
| Types | 1 | 0 |  |

**Added constructors** : `sendMessageCancelAction` , `sendMessageChooseContactAction` , `sendMessageGeoLocationAction` , `sendMessageRecordAudioAction` , `sendMessageRecordVideoAction` , `sendMessageTypingAction` , `sendMessageUploadAudioAction` , `sendMessageUploadDocumentAction` , `sendMessageUploadPhotoAction` , `sendMessageUploadVideoAction`

**Changed constructors**

* `message` : id `22eb6aba` → `567699b3` , added `flags:int` , removed `out:Bool` , removed `unread:Bool`
* `messageForwarded` : id `05f46804` → `a367e716` , added `flags:int` , removed `out:Bool` , removed `unread:Bool`
* `messageService` : id `9f8d60bb` → `1d86f70e` , added `flags:int` , removed `out:Bool` , removed `unread:Bool`
* `updateChatUserTyping` : id `3c46cfe6` → `9a65ea1f` , added `action:SendMessageAction`
* `updateUserTyping` : id `6baa8508` → `5c486927` , added `action:SendMessageAction`

**Added methods** : `invokeWithLayer17` , `messages.readMessageContents`

**Removed methods** : `invokeWithLayer16`

**Changed methods**

* `messages.readHistory` : id `b04f2510` → `eed884c6` , added `read_contents:Bool`
* `messages.setTyping` : id `719839e9` → `a3825e50` , added `action:SendMessageAction` , removed `typing:Bool`

**Added types** : `SendMessageAction`

## Layer 16

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/16.json) , compared with layer 15

Layer 16 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 0 | 0 |
| Methods | 1 | 1 | 0 |
| Types | 0 | 0 |  |

**Added constructors** : `auth.sentAppCode`

**Added methods** : `invokeWithLayer16`

**Removed methods** : `invokeWithLayer15`

## Layer 15

2014-07-04 , [telegramdesktop/tdesktop@29d6bf46](https://raw.githubusercontent.com/telegramdesktop/tdesktop/29d6bf46c8578ac5dfbd379348d63cf010ec1921/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 14

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 0 | 0 |
| Methods | 0 | 0 | 0 |
| Types | 0 | 0 |  |

**Added constructors** : `inputMessagesFilterAudio`

## Layer 14

2014-05-30 , [telegramdesktop/tdesktop@4221fe66](https://raw.githubusercontent.com/telegramdesktop/tdesktop/4221fe666f13f1d83c27c5f64e83d9bc8b3cfb51/Telegram/SourceFiles/mtproto/scheme.tl) , compared with layer 13

Layer 13 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 6 | 0 | 1 |
| Methods | 1 | 1 | 0 |
| Types | 1 | 0 |  |

**Added constructors** : `notifyAll` , `notifyChats` , `notifyPeer` , `notifyUsers` , `updateNotifySettings` , `updateUserBlocked`

**Changed constructors**

* `dialog` : id `214a8cdf` → `ab3a99ac` , added `notify_settings:PeerNotifySettings`

**Added methods** : `invokeWithLayer14`

**Removed methods** : `invokeWithLayer13`

**Added types** : `NotifyPeer`

## Layer 13

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/13.json) , compared with layer 12

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 0 | 6 |
| Methods | 1 | 1 | 0 |
| Types | 0 | 0 |  |

**Changed constructors**

* `audio` : id `427425e7` → `c7ac6496` , added `mime_type:string`
* `contacts.importedContacts` : id `d1cd0a4c` → `ad524315` , added `retry_contacts:Vector<long>`
* `inputMediaUploadedAudio` : id `61a6d436` → `4e498cab` , added `mime_type:string`
* `inputMediaUploadedThumbVideo` : id `e628a145` → `9912dabf` , added `mime_type:string`
* `inputMediaUploadedVideo` : id `4847d92a` → `133ad6f6` , added `mime_type:string`
* `video` : id `5a04a49f` → `388fa391` , added `mime_type:string`

**Added methods** : `invokeWithLayer13`

**Removed methods** : `invokeWithLayer12`

## Layer 12

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/12.json) , compared with layer 11

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 0 | 2 |
| Methods | 2 | 1 | 0 |
| Types | 1 | 0 |  |

**Added constructors** : `help.support`

**Changed constructors**

* `auth.sentCode` : id `2215bcbd` → `efed51d9` , added `send_call_timeout:int` , added `is_password:Bool`
* `config` : id `232d5905` → `2e54dd74` , added `broadcast_size_max:int`

**Added methods** : `help.getSupport` , `invokeWithLayer12`

**Removed methods** : `invokeWithLayer11`

**Added types** : `help.Support`

## Layer 11

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/11.json) , compared with layer 10

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 0 | 2 |
| Methods | 1 | 1 | 0 |
| Types | 0 | 0 |  |

**Changed constructors**

* `encryptedChat` : id `6601d14f` → `fa56ce36` , removed `nonce:bytes`
* `encryptedChatRequested` : id `fda9a7b7` → `c878527e` , removed `nonce:bytes`

**Added methods** : `invokeWithLayer11`

**Removed methods** : `invokeWithLayer10`

## Layer 10

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/10.json) , compared with layer 9

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 20 | 0 | 0 |
| Methods | 1 | 1 | 0 |
| Types | 4 | 0 |  |

**Added constructors** : `audio` , `audioEmpty` , `document` , `documentEmpty` , `inputAudio` , `inputAudioEmpty` , `inputAudioFileLocation` , `inputDocument` , `inputDocumentEmpty` , `inputDocumentFileLocation` , `inputMediaAudio` , `inputMediaDocument` , `inputMediaUploadedAudio` , `inputMediaUploadedDocument` , `inputMediaUploadedThumbDocument` , `messageMediaAudio` , `messageMediaDocument` , `updateChatParticipantAdd` , `updateChatParticipantDelete` , `updateDcOptions`

**Added methods** : `invokeWithLayer10`

**Removed methods** : `invokeWithLayer9`

**Added types** : `Audio` , `Document` , `InputAudio` , `InputDocument`

## Layer 9

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/9.json) , compared with layer 8

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 2 | 0 | 0 |
| Methods | 3 | 1 | 0 |
| Types | 0 | 0 |  |

**Added constructors** : `inputEncryptedFileBigUploaded` , `inputFileBig`

**Added methods** : `initConnection` , `invokeWithLayer9` , `upload.saveBigFilePart`

**Removed methods** : `invokeWithLayer8`

## Layer 8

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/8.json) , compared with layer 7

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 22 | 0 | 3 |
| Methods | 12 | 1 | 1 |
| Types | 7 | 0 |  |

**Added constructors** : `encryptedChat` , `encryptedChatDiscarded` , `encryptedChatEmpty` , `encryptedChatRequested` , `encryptedChatWaiting` , `encryptedFile` , `encryptedFileEmpty` , `encryptedMessage` , `encryptedMessageService` , `inputEncryptedChat` , `inputEncryptedFile` , `inputEncryptedFileEmpty` , `inputEncryptedFileLocation` , `inputEncryptedFileUploaded` , `messages.dhConfig` , `messages.dhConfigNotModified` , `messages.sentEncryptedFile` , `messages.sentEncryptedMessage` , `updateEncryptedChatTyping` , `updateEncryptedMessagesRead` , `updateEncryption` , `updateNewEncryptedMessage`

**Changed constructors**

* `updates.difference` : id `8adb0077` → `00f49ca0` , added `new_encrypted_messages:Vector<EncryptedMessage>`
* `updates.differenceSlice` : id `c5e839b4` → `a8fb1981` , added `new_encrypted_messages:Vector<EncryptedMessage>`
* `updates.state` : id `0a0d9c0c` → `a56c2a3e` , added `qts:int`

**Added methods** : `invokeWithLayer8` , `messages.acceptEncryption` , `messages.discardEncryption` , `messages.getDhConfig` , `messages.readEncryptedHistory` , `messages.receivedQueue` , `messages.reportEncryptedSpam` , `messages.requestEncryption` , `messages.sendEncrypted` , `messages.sendEncryptedFile` , `messages.sendEncryptedService` , `messages.setEncryptedTyping`

**Removed methods** : `invokeWithLayer7`

**Changed methods**

* `updates.getDifference` : id `5b36855a` → `0a041495` , added `qts:int`

**Added types** : `EncryptedChat` , `EncryptedFile` , `EncryptedMessage` , `InputEncryptedChat` , `InputEncryptedFile` , `messages.DhConfig` , `messages.SentEncryptedMessage`

## Layer 7

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/7.json) , compared with layer 6

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 1 | 0 |
| Methods | 1 | 0 | 0 |
| Types | 0 | 1 |  |

**Added constructors** : `wallPaperSolid`

**Removed constructors** : `invokeWithLayer6`

**Added methods** : `invokeWithLayer7`

**Removed types** : `X`

## Layer 6

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/6.json) , compared with layer 5

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 1 | 0 | 0 |
| Methods | 0 | 1 | 0 |
| Types | 1 | 0 |  |

**Added constructors** : `invokeWithLayer6`

**Removed methods** : `invokeWithLayer5`

**Added types** : `X`

## Layer 5

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/5.json) , compared with layer 4

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 0 | 0 |
| Methods | 1 | 0 | 2 |
| Types | 0 | 0 |  |

**Added methods** : `invokeWithLayer5`

**Changed methods**

* `account.registerDevice` : id `a28557ac` → `446c712c` , added `lang_code:string`
* `auth.sendCode` : id `d16ff372` → `768d5f4d` , added `lang_code:string`

## Layer 4

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/4.json) , compared with layer 3

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 0 | 0 |
| Methods | 0 | 1 | 0 |
| Types | 0 | 0 |  |

**Removed methods** : `invokeWithLayer3`

## Layer 3

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/3.json) , compared with layer 2

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 3 | 0 | 0 |
| Methods | 1 | 1 | 0 |
| Types | 0 | 0 |  |

**Added constructors** : `messages.sentMessageLink` , `messages.statedMessageLink` , `messages.statedMessagesLinks`

**Added methods** : `invokeWithLayer3`

**Removed methods** : `invokeWithLayer2`

## Layer 2

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/2.json) , compared with layer 1

| | Added | Removed | Changed |
|---|---|---|---|
| Constructors | 0 | 0 | 4 |
| Methods | 2 | 1 | 0 |
| Types | 0 | 0 |  |

**Changed constructors**

* `inputPeerNotifySettings` : id `3cf4b1be` → `46a2ce98` , added `events_mask:int` , removed `events:InputPeerNotifyEvents`
* `peerNotifySettings` : id `ddbcd4a5` → `8d5e11ee` , added `events_mask:int` , removed `events:PeerNotifyEvents`
* `updateUserPhoto` : id `bb8ba607` → `95313b0c` , added `date:int` , added `previous:Bool`
* `userProfilePhoto` : id `990d1493` → `d559d8c8` , added `photo_id:long`

**Added methods** : `invokeWithLayer2` , `photos.getUserPhotos`

**Removed methods** : `invokeWithLayer1`

## Layer 1

JSON schema of Telegram Android , [DrKLO/Telegram@21bdbae7](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/1.json)

The first archived layer , 187 constructors and 66 methods
