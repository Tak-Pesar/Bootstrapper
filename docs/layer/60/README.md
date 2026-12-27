[Overview](../../README.md) / [Layers](../../layers.md) / Layer 60

# Layer 60

Compared with layer 59

* Source : [DrKLO/Telegram](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/60.json)
* Files : `60.json`
* Previous : [Layer 59](../../layer/59/README.md)
* Next : [Layer 61](../../layer/61/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/60/](https://tl.liveproto.dev/layer/60/)

Layer 60 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

## Constructors `+3 ~1`

### Added 3

```diff
+ inputPrivacyKeyPhoneCall#fabadc5f = InputPrivacyKey;
+ privacyKeyPhoneCall#3d662b7b = PrivacyKey;
+ sendMessageGamePlayAction#dd6a8f48 = SendMessageAction;
```

[`inputPrivacyKeyPhoneCall`](../../constructor/inputPrivacyKeyPhoneCall/README.md) , [`privacyKeyPhoneCall`](../../constructor/privacyKeyPhoneCall/README.md) , [`sendMessageGamePlayAction`](../../constructor/sendMessageGamePlayAction/README.md)

### Changed 1

```diff
- config#9a6b2e2a flags:# date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int chat_big_size:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int rating_e_decay:int stickers_recent_limit:int tmp_sessions:flags.0?int disabled_features:Vector<DisabledFeature> = Config;
+ config#b6735d71 flags:# phonecalls_enabled:flags.1?true date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int chat_big_size:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int rating_e_decay:int stickers_recent_limit:int tmp_sessions:flags.0?int call_receive_timeout_ms:int call_ring_timeout_ms:int call_connect_timeout_ms:int call_packet_timeout_ms:int disabled_features:Vector<DisabledFeature> = Config;
```

[`config`](../../constructor/config/README.md)
