[Overview](../../README.md) / [Layers](../../layers.md) / Layer 65

# Layer 65

Compared with layer 62

* Date : 2017-03-31
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/df6972eeba0960de920ab733f032e3c75ad97def/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 62](../../layer/62/README.md)
* Next : [Layer 66](../../layer/66/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/65/](https://tl.liveproto.dev/layer/65/)

## Methods `+16 ~4`

### Added 16

```diff
+ account.getTmpPassword#4a82327e password_hash:bytes period:int = account.TmpPassword;
+ bots.answerWebhookJSONQuery#e6213f4d query_id:long data:DataJSON = Bool;
+ bots.sendCustomRequest#aa2769ed custom_method:string params:DataJSON = DataJSON;
+ messages.setBotPrecheckoutResults#9c2dd95 flags:# success:flags.1?true query_id:long error:flags.0?string = Bool;
+ messages.setBotShippingResults#e5f672fa flags:# query_id:long error:flags.0?string shipping_options:flags.1?Vector<ShippingOption> = Bool;
+ payments.clearSavedInfo#d83d70c1 flags:# credentials:flags.0?true info:flags.1?true = Bool;
+ payments.getPaymentForm#99f09745 msg_id:int = payments.PaymentForm;
+ payments.getPaymentReceipt#a092a980 msg_id:int = payments.PaymentReceipt;
+ payments.getSavedInfo#227d824b = payments.SavedInfo;
+ payments.sendPaymentForm#2b8879b3 flags:# msg_id:int requested_info_id:flags.0?string shipping_option_id:flags.1?string credentials:InputPaymentCredentials = payments.PaymentResult;
+ payments.validateRequestedInfo#770a8e74 flags:# save:flags.0?true msg_id:int info:PaymentRequestedInfo = payments.ValidatedRequestedInfo;
+ phone.confirmCall#2efe1722 peer:InputPhoneCall g_a:bytes key_fingerprint:long protocol:PhoneCallProtocol = phone.PhoneCall;
+ phone.getCallConfig#55451fa9 = DataJSON;
+ phone.saveCallDebug#277add7e peer:InputPhoneCall debug:DataJSON = Bool;
+ phone.setCallRating#1c536a34 peer:InputPhoneCall rating:int comment:string = Updates;
+ upload.getWebFile#24e6818d location:InputWebFileLocation offset:int limit:int = upload.WebFile;
```

[`account.getTmpPassword`](../../method/account.getTmpPassword/README.md) , [`bots.answerWebhookJSONQuery`](../../method/bots.answerWebhookJSONQuery/README.md) , [`bots.sendCustomRequest`](../../method/bots.sendCustomRequest/README.md) , [`messages.setBotPrecheckoutResults`](../../method/messages.setBotPrecheckoutResults/README.md) , [`messages.setBotShippingResults`](../../method/messages.setBotShippingResults/README.md) , [`payments.clearSavedInfo`](../../method/payments.clearSavedInfo/README.md) , [`payments.getPaymentForm`](../../method/payments.getPaymentForm/README.md) , [`payments.getPaymentReceipt`](../../method/payments.getPaymentReceipt/README.md) , [`payments.getSavedInfo`](../../method/payments.getSavedInfo/README.md) , [`payments.sendPaymentForm`](../../method/payments.sendPaymentForm/README.md) , [`payments.validateRequestedInfo`](../../method/payments.validateRequestedInfo/README.md) , [`phone.confirmCall`](../../method/phone.confirmCall/README.md) , [`phone.getCallConfig`](../../method/phone.getCallConfig/README.md) , [`phone.saveCallDebug`](../../method/phone.saveCallDebug/README.md) , [`phone.setCallRating`](../../method/phone.setCallRating/README.md) , [`upload.getWebFile`](../../method/upload.getWebFile/README.md)

### Changed 4

```diff
- help.getAppChangelog#b921197a = help.AppChangelog;
+ help.getAppChangelog#9010ef6f prev_app_version:string = Updates;
- phone.acceptCall#220f0b20 peer:InputPhoneCall g_b:bytes key_fingerprint:long protocol:PhoneCallProtocol = phone.PhoneCall;
+ phone.acceptCall#3bd2b4a0 peer:InputPhoneCall g_b:bytes protocol:PhoneCallProtocol = phone.PhoneCall;
- phone.discardCall#5dfbcddc peer:InputPhoneCall duration:int reason:PhoneCallDiscardReason connection_id:long = Bool;
+ phone.discardCall#78d413a6 peer:InputPhoneCall duration:int reason:PhoneCallDiscardReason connection_id:long = Updates;
- phone.requestCall#a41aa5e4 user_id:InputUser random_id:int g_a:bytes protocol:PhoneCallProtocol = phone.PhoneCall;
+ phone.requestCall#5b95b3d4 user_id:InputUser random_id:int g_a_hash:bytes protocol:PhoneCallProtocol = phone.PhoneCall;
```

[`phone.acceptCall`](../../method/phone.acceptCall/README.md) , [`phone.discardCall`](../../method/phone.discardCall/README.md) , [`phone.requestCall`](../../method/phone.requestCall/README.md)

## Constructors `+31 ~4 -2`

### Added 31

```diff
+ account.tmpPassword#db64fd34 tmp_password:bytes valid_until:int = account.TmpPassword;
+ dataJSON#7d748d04 data:string = DataJSON;
+ inputMediaInvoice#92153685 flags:# title:string description:string photo:flags.0?InputWebDocument invoice:Invoice payload:bytes provider:string start_param:string = InputMedia;
+ inputPaymentCredentials#3417d728 flags:# save:flags.0?true data:DataJSON = InputPaymentCredentials;
+ inputPaymentCredentialsSaved#c10eb2cf id:string tmp_password:bytes = InputPaymentCredentials;
+ inputWebDocument#9bed434d url:string size:int mime_type:string attributes:Vector<DocumentAttribute> = InputWebDocument;
+ inputWebFileLocation#c239d686 url:string access_hash:long = InputWebFileLocation;
+ invoice#c30aa358 flags:# test:flags.0?true name_requested:flags.1?true phone_requested:flags.2?true email_requested:flags.3?true shipping_address_requested:flags.4?true flexible:flags.5?true currency:string prices:Vector<LabeledPrice> = Invoice;
+ keyboardButtonBuy#afd93fbb text:string = KeyboardButton;
+ labeledPrice#cb296bf8 label:string amount:long = LabeledPrice;
+ messageActionPaymentSent#40699cd0 currency:string total_amount:long = MessageAction;
+ messageActionPaymentSentMe#8f31b327 flags:# currency:string total_amount:long payload:bytes info:flags.0?PaymentRequestedInfo shipping_option_id:flags.1?string charge:PaymentCharge = MessageAction;
+ messageMediaInvoice#84551347 flags:# shipping_address_requested:flags.1?true test:flags.3?true title:string description:string photo:flags.0?WebDocument receipt_msg_id:flags.2?int currency:string total_amount:long start_param:string = MessageMedia;
+ paymentCharge#ea02c27e id:string provider_charge_id:string = PaymentCharge;
+ paymentRequestedInfo#909c3f94 flags:# name:flags.0?string phone:flags.1?string email:flags.2?string shipping_address:flags.3?PostAddress = PaymentRequestedInfo;
+ payments.paymentForm#3f56aea3 flags:# can_save_credentials:flags.2?true password_missing:flags.3?true bot_id:int invoice:Invoice provider_id:int url:string native_provider:flags.4?string native_params:flags.4?DataJSON saved_info:flags.0?PaymentRequestedInfo saved_credentials:flags.1?PaymentSavedCredentials users:Vector<User> = payments.PaymentForm;
+ payments.paymentReceipt#500911e1 flags:# date:int bot_id:int invoice:Invoice provider_id:int info:flags.0?PaymentRequestedInfo shipping:flags.1?ShippingOption currency:string total_amount:long credentials_title:string users:Vector<User> = payments.PaymentReceipt;
+ payments.paymentResult#4e5f810d updates:Updates = payments.PaymentResult;
+ payments.paymentVerficationNeeded#6b56b921 url:string = payments.PaymentResult;
+ payments.savedInfo#fb8fe43c flags:# has_saved_credentials:flags.1?true saved_info:flags.0?PaymentRequestedInfo = payments.SavedInfo;
+ payments.validatedRequestedInfo#d1451883 flags:# id:flags.0?string shipping_options:flags.1?Vector<ShippingOption> = payments.ValidatedRequestedInfo;
+ paymentSavedCredentialsCard#cdc27a1f id:string title:string = PaymentSavedCredentials;
+ phoneCallAccepted#6d003d3f id:long access_hash:long date:int admin_id:int participant_id:int g_b:bytes protocol:PhoneCallProtocol = PhoneCall;
+ postAddress#1e8caaeb street_line1:string street_line2:string city:string state:string country_iso2:string post_code:string = PostAddress;
+ shippingOption#b6213cdf id:string title:string prices:Vector<LabeledPrice> = ShippingOption;
+ updateBotPrecheckoutQuery#5d2f3aa9 flags:# query_id:long user_id:int payload:bytes info:flags.0?PaymentRequestedInfo shipping_option_id:flags.1?string currency:string total_amount:long = Update;
+ updateBotShippingQuery#e0cdc940 query_id:long user_id:int payload:bytes shipping_address:PostAddress = Update;
+ updateBotWebhookJSON#8317c0c3 data:DataJSON = Update;
+ updateBotWebhookJSONQuery#9b9240a6 query_id:long data:DataJSON timeout:int = Update;
+ upload.webFile#21e753bc size:int mime_type:string file_type:storage.FileType mtime:int bytes:bytes = upload.WebFile;
+ webDocument#c61acbd8 url:string access_hash:long size:int mime_type:string attributes:Vector<DocumentAttribute> dc_id:int = WebDocument;
```

[`account.tmpPassword`](../../constructor/account.tmpPassword/README.md) , [`dataJSON`](../../constructor/dataJSON/README.md) , [`inputMediaInvoice`](../../constructor/inputMediaInvoice/README.md) , [`inputPaymentCredentials`](../../constructor/inputPaymentCredentials/README.md) , [`inputPaymentCredentialsSaved`](../../constructor/inputPaymentCredentialsSaved/README.md) , [`inputWebDocument`](../../constructor/inputWebDocument/README.md) , [`inputWebFileLocation`](../../constructor/inputWebFileLocation/README.md) , [`invoice`](../../constructor/invoice/README.md) , [`labeledPrice`](../../constructor/labeledPrice/README.md) , [`messageActionPaymentSent`](../../constructor/messageActionPaymentSent/README.md) , [`messageActionPaymentSentMe`](../../constructor/messageActionPaymentSentMe/README.md) , [`messageMediaInvoice`](../../constructor/messageMediaInvoice/README.md) , [`paymentCharge`](../../constructor/paymentCharge/README.md) , [`paymentRequestedInfo`](../../constructor/paymentRequestedInfo/README.md) , [`payments.paymentForm`](../../constructor/payments.paymentForm/README.md) , [`payments.paymentReceipt`](../../constructor/payments.paymentReceipt/README.md) , [`payments.paymentResult`](../../constructor/payments.paymentResult/README.md) , [`payments.savedInfo`](../../constructor/payments.savedInfo/README.md) , [`payments.validatedRequestedInfo`](../../constructor/payments.validatedRequestedInfo/README.md) , [`paymentSavedCredentialsCard`](../../constructor/paymentSavedCredentialsCard/README.md) , [`phoneCallAccepted`](../../constructor/phoneCallAccepted/README.md) , [`postAddress`](../../constructor/postAddress/README.md) , [`shippingOption`](../../constructor/shippingOption/README.md) , [`updateBotPrecheckoutQuery`](../../constructor/updateBotPrecheckoutQuery/README.md) , [`updateBotShippingQuery`](../../constructor/updateBotShippingQuery/README.md) , [`updateBotWebhookJSON`](../../constructor/updateBotWebhookJSON/README.md) , [`updateBotWebhookJSONQuery`](../../constructor/updateBotWebhookJSONQuery/README.md) , [`upload.webFile`](../../constructor/upload.webFile/README.md) , [`webDocument`](../../constructor/webDocument/README.md)

### Changed 4

```diff
- config#3af6fb5f flags:# phonecalls_enabled:flags.1?true date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int chat_big_size:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int rating_e_decay:int stickers_recent_limit:int tmp_sessions:flags.0?int pinned_dialogs_count_max:int call_receive_timeout_ms:int call_ring_timeout_ms:int call_connect_timeout_ms:int call_packet_timeout_ms:int disabled_features:Vector<DisabledFeature> = Config;
+ config#cb601684 flags:# phonecalls_enabled:flags.1?true date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int chat_big_size:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int rating_e_decay:int stickers_recent_limit:int tmp_sessions:flags.0?int pinned_dialogs_count_max:int call_receive_timeout_ms:int call_ring_timeout_ms:int call_connect_timeout_ms:int call_packet_timeout_ms:int me_url_prefix:string disabled_features:Vector<DisabledFeature> = Config;
- phoneCallDiscarded#50ca4de1 flags:# id:long reason:flags.0?PhoneCallDiscardReason duration:flags.1?int = PhoneCall;
+ phoneCallDiscarded#50ca4de1 flags:# need_rating:flags.2?true need_debug:flags.3?true id:long reason:flags.0?PhoneCallDiscardReason duration:flags.1?int = PhoneCall;
- phoneCallRequested#6c448ae8 id:long access_hash:long date:int admin_id:int participant_id:int g_a:bytes protocol:PhoneCallProtocol = PhoneCall;
+ phoneCallRequested#83761ce4 id:long access_hash:long date:int admin_id:int participant_id:int g_a_hash:bytes protocol:PhoneCallProtocol = PhoneCall;
- userFull#f220f3f flags:# blocked:flags.0?true phone_calls_available:flags.4?true user:User about:flags.1?string link:contacts.Link profile_photo:flags.2?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo common_chats_count:int = UserFull;
+ userFull#f220f3f flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true user:User about:flags.1?string link:contacts.Link profile_photo:flags.2?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo common_chats_count:int = UserFull;
```

[`config`](../../constructor/config/README.md) , [`phoneCallDiscarded`](../../constructor/phoneCallDiscarded/README.md) , [`phoneCallRequested`](../../constructor/phoneCallRequested/README.md) , [`userFull`](../../constructor/userFull/README.md)

### Removed 2

```diff
- help.appChangelog#2a137e7c message:string media:MessageMedia entities:Vector<MessageEntity> = help.AppChangelog;
- help.appChangelogEmpty#af7e0394 = help.AppChangelog;
```

## Types `+19 -1`

### Added 19

[`account.TmpPassword`](../../type/account.TmpPassword/README.md) , [`DataJSON`](../../type/DataJSON/README.md) , [`InputPaymentCredentials`](../../type/InputPaymentCredentials/README.md) , [`InputWebDocument`](../../type/InputWebDocument/README.md) , [`InputWebFileLocation`](../../type/InputWebFileLocation/README.md) , [`Invoice`](../../type/Invoice/README.md) , [`LabeledPrice`](../../type/LabeledPrice/README.md) , [`PaymentCharge`](../../type/PaymentCharge/README.md) , [`PaymentRequestedInfo`](../../type/PaymentRequestedInfo/README.md) , [`payments.PaymentForm`](../../type/payments.PaymentForm/README.md) , [`payments.PaymentReceipt`](../../type/payments.PaymentReceipt/README.md) , [`payments.PaymentResult`](../../type/payments.PaymentResult/README.md) , [`payments.SavedInfo`](../../type/payments.SavedInfo/README.md) , [`payments.ValidatedRequestedInfo`](../../type/payments.ValidatedRequestedInfo/README.md) , [`PaymentSavedCredentials`](../../type/PaymentSavedCredentials/README.md) , [`PostAddress`](../../type/PostAddress/README.md) , [`ShippingOption`](../../type/ShippingOption/README.md) , [`upload.WebFile`](../../type/upload.WebFile/README.md) , [`WebDocument`](../../type/WebDocument/README.md)

### Removed 1

`help.AppChangelog`
