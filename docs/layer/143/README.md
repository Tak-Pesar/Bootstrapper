[Overview](../../README.md) / [Layers](../../layers.md) / Layer 143

# Layer 143

Compared with layer 142

* Date : 2022-06-08
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/aaf1383304bb143c1682c424f92f5f3e18748b50/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 142](../../layer/142/README.md)
* Next : [Layer 144](../../layer/144/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/143/](https://tl.liveproto.dev/layer/143/)

## Methods `+8 ~7`

### Added 8

```diff
+ help.getPremiumPromo#b81b93d4 = help.PremiumPromo;
+ messages.rateTranscribedAudio#7f1d072f peer:InputPeer msg_id:int transcription_id:long good:Bool = Bool;
+ messages.transcribeAudio#269e9a49 peer:InputPeer msg_id:int = messages.TranscribedAudio;
+ payments.assignAppStoreTransaction#fec13c6 flags:# restore:flags.0?true transaction_id:string receipt:bytes = Updates;
+ payments.assignPlayMarketTransaction#4faa4aed purchase_token:string = Updates;
+ payments.canPurchasePremium#aa6a90c8 = Bool;
+ payments.requestRecurringPayment#146e958d user_id:InputUser recurring_init_charge:string invoice_media:InputMedia = Updates;
+ payments.restorePlayMarketReceipt#d164e36a receipt:bytes = Updates;
```

[`help.getPremiumPromo`](../../method/help.getPremiumPromo/README.md) , [`messages.rateTranscribedAudio`](../../method/messages.rateTranscribedAudio/README.md) , [`messages.transcribeAudio`](../../method/messages.transcribeAudio/README.md) , [`payments.assignAppStoreTransaction`](../../method/payments.assignAppStoreTransaction/README.md) , [`payments.assignPlayMarketTransaction`](../../method/payments.assignPlayMarketTransaction/README.md)

### Changed 7

```diff
- account.initTakeoutSession#f05b4804 flags:# contacts:flags.0?true message_users:flags.1?true message_chats:flags.2?true message_megagroups:flags.3?true message_channels:flags.4?true files:flags.5?true file_max_size:flags.5?int = account.Takeout;
+ account.initTakeoutSession#8ef3eab0 flags:# contacts:flags.0?true message_users:flags.1?true message_chats:flags.2?true message_megagroups:flags.3?true message_channels:flags.4?true files:flags.5?true file_max_size:flags.5?long = account.Takeout;
- messages.getDocumentByHash#338e2464 sha256:bytes size:int mime_type:string = Document;
+ messages.getDocumentByHash#b1f2061f sha256:bytes size:long mime_type:string = Document;
- payments.exportInvoice#fa7b08fd user_id:InputUser invoice_media:InputMedia = payments.ExportedInvoice;
+ payments.exportInvoice#f91b065 invoice_media:InputMedia = payments.ExportedInvoice;
- upload.getCdnFile#2000bcc3 file_token:bytes offset:int limit:int = upload.CdnFile;
+ upload.getCdnFile#395f69da file_token:bytes offset:long limit:int = upload.CdnFile;
- upload.getCdnFileHashes#4da54231 file_token:bytes offset:int = Vector<FileHash>;
+ upload.getCdnFileHashes#91dc3f31 file_token:bytes offset:long = Vector<FileHash>;
- upload.getFile#b15a9afc flags:# precise:flags.0?true cdn_supported:flags.1?true location:InputFileLocation offset:int limit:int = upload.File;
+ upload.getFile#be5335be flags:# precise:flags.0?true cdn_supported:flags.1?true location:InputFileLocation offset:long limit:int = upload.File;
- upload.getFileHashes#c7025931 location:InputFileLocation offset:int = Vector<FileHash>;
+ upload.getFileHashes#9156982a location:InputFileLocation offset:long = Vector<FileHash>;
```

[`account.initTakeoutSession`](../../method/account.initTakeoutSession/README.md) , [`messages.getDocumentByHash`](../../method/messages.getDocumentByHash/README.md) , [`payments.exportInvoice`](../../method/payments.exportInvoice/README.md) , [`upload.getCdnFile`](../../method/upload.getCdnFile/README.md) , [`upload.getCdnFileHashes`](../../method/upload.getCdnFileHashes/README.md) , [`upload.getFile`](../../method/upload.getFile/README.md) , [`upload.getFileHashes`](../../method/upload.getFileHashes/README.md)

## Constructors `+4 ~12`

### Added 4

```diff
+ dialogFilterDefault#363293ae = DialogFilter;
+ help.premiumPromo#8a4f3c29 status_text:string status_entities:Vector<MessageEntity> video_sections:Vector<string> videos:Vector<Document> currency:string monthly_amount:long users:Vector<User> = help.PremiumPromo;
+ messages.transcribedAudio#93752c52 flags:# pending:flags.0?true transcription_id:long text:string = messages.TranscribedAudio;
+ updateTranscribedAudio#84cd5a flags:# pending:flags.0?true peer:Peer msg_id:int transcription_id:long text:string = Update;
```

[`dialogFilterDefault`](../../constructor/dialogFilterDefault/README.md) , [`help.premiumPromo`](../../constructor/help.premiumPromo/README.md) , [`messages.transcribedAudio`](../../constructor/messages.transcribedAudio/README.md) , [`updateTranscribedAudio`](../../constructor/updateTranscribedAudio/README.md)

### Changed 12

```diff
- attachMenuBot#c8aa2cd2 flags:# inactive:flags.0?true bot_id:long short_name:string peer_types:Vector<AttachMenuPeerType> icons:Vector<AttachMenuBotIcon> = AttachMenuBot;
+ attachMenuBot#c8aa2cd2 flags:# inactive:flags.0?true has_settings:flags.1?true bot_id:long short_name:string peer_types:Vector<AttachMenuPeerType> icons:Vector<AttachMenuBotIcon> = AttachMenuBot;
- autoDownloadSettings#e04232f3 flags:# disabled:flags.0?true video_preload_large:flags.1?true audio_preload_next:flags.2?true phonecalls_less_data:flags.3?true photo_size_max:int video_size_max:int file_size_max:int video_upload_maxbitrate:int = AutoDownloadSettings;
+ autoDownloadSettings#8efab953 flags:# disabled:flags.0?true video_preload_large:flags.1?true audio_preload_next:flags.2?true phonecalls_less_data:flags.3?true photo_size_max:int video_size_max:long file_size_max:long video_upload_maxbitrate:int = AutoDownloadSettings;
- document#1e87342b flags:# id:long access_hash:long file_reference:bytes date:int mime_type:string size:int thumbs:flags.0?Vector<PhotoSize> video_thumbs:flags.1?Vector<VideoSize> dc_id:int attributes:Vector<DocumentAttribute> = Document;
+ document#8fd4c4d8 flags:# id:long access_hash:long file_reference:bytes date:int mime_type:string size:long thumbs:flags.0?Vector<PhotoSize> video_thumbs:flags.1?Vector<VideoSize> dc_id:int attributes:Vector<DocumentAttribute> = Document;
- encryptedFile#4a70994c id:long access_hash:long size:int dc_id:int key_fingerprint:int = EncryptedFile;
+ encryptedFile#a8008cd8 id:long access_hash:long size:long dc_id:int key_fingerprint:int = EncryptedFile;
- fileHash#6242c773 offset:int limit:int hash:bytes = FileHash;
+ fileHash#f39b035c offset:long limit:int hash:bytes = FileHash;
- invoice#cd886e0 flags:# test:flags.0?true name_requested:flags.1?true phone_requested:flags.2?true email_requested:flags.3?true shipping_address_requested:flags.4?true flexible:flags.5?true phone_to_provider:flags.6?true email_to_provider:flags.7?true currency:string prices:Vector<LabeledPrice> max_tip_amount:flags.8?long suggested_tip_amounts:flags.8?Vector<long> = Invoice;
+ invoice#3e85a91b flags:# test:flags.0?true name_requested:flags.1?true phone_requested:flags.2?true email_requested:flags.3?true shipping_address_requested:flags.4?true flexible:flags.5?true phone_to_provider:flags.6?true email_to_provider:flags.7?true recurring:flags.9?true currency:string prices:Vector<LabeledPrice> max_tip_amount:flags.8?long suggested_tip_amounts:flags.8?Vector<long> recurring_terms_url:flags.9?string = Invoice;
- messageActionPaymentSent#40699cd0 currency:string total_amount:long = MessageAction;
+ messageActionPaymentSent#96163f56 flags:# recurring_init:flags.2?true recurring_used:flags.3?true currency:string total_amount:long invoice_slug:flags.0?string = MessageAction;
- messageActionPaymentSentMe#8f31b327 flags:# currency:string total_amount:long payload:bytes info:flags.0?PaymentRequestedInfo shipping_option_id:flags.1?string charge:PaymentCharge = MessageAction;
+ messageActionPaymentSentMe#8f31b327 flags:# recurring_init:flags.2?true recurring_used:flags.3?true currency:string total_amount:long payload:bytes info:flags.0?PaymentRequestedInfo shipping_option_id:flags.1?string charge:PaymentCharge = MessageAction;
- messageMediaDocument#9cb070d7 flags:# document:flags.0?Document ttl_seconds:flags.2?int = MessageMedia;
+ messageMediaDocument#9cb070d7 flags:# nopremium:flags.3?true document:flags.0?Document ttl_seconds:flags.2?int = MessageMedia;
- payments.paymentForm#b0133b37 flags:# can_save_credentials:flags.2?true password_missing:flags.3?true test:flags.6?true form_id:long bot_id:long title:string description:string photo:flags.5?WebDocument invoice:Invoice provider_id:long url:string native_provider:flags.4?string native_params:flags.4?DataJSON saved_info:flags.0?PaymentRequestedInfo saved_credentials:flags.1?PaymentSavedCredentials users:Vector<User> = payments.PaymentForm;
+ payments.paymentForm#b0133b37 flags:# can_save_credentials:flags.2?true password_missing:flags.3?true form_id:long bot_id:long title:string description:string photo:flags.5?WebDocument invoice:Invoice provider_id:long url:string native_provider:flags.4?string native_params:flags.4?DataJSON saved_info:flags.0?PaymentRequestedInfo saved_credentials:flags.1?PaymentSavedCredentials users:Vector<User> = payments.PaymentForm;
- secureFile#e0277a62 id:long access_hash:long size:int dc_id:int date:int file_hash:bytes secret:bytes = SecureFile;
+ secureFile#7d09c27e id:long access_hash:long size:long dc_id:int date:int file_hash:bytes secret:bytes = SecureFile;
- user#3ff6ecb0 flags:# self:flags.10?true contact:flags.11?true mutual_contact:flags.12?true deleted:flags.13?true bot:flags.14?true bot_chat_history:flags.15?true bot_nochats:flags.16?true verified:flags.17?true restricted:flags.18?true min:flags.20?true bot_inline_geo:flags.21?true support:flags.23?true scam:flags.24?true apply_min_photo:flags.25?true fake:flags.26?true bot_attach_menu:flags.27?true premium:flags.28?true id:long access_hash:flags.0?long first_name:flags.1?string last_name:flags.2?string username:flags.3?string phone:flags.4?string photo:flags.5?UserProfilePhoto status:flags.6?UserStatus bot_info_version:flags.14?int restriction_reason:flags.18?Vector<RestrictionReason> bot_inline_placeholder:flags.19?string lang_code:flags.22?string = User;
+ user#3ff6ecb0 flags:# self:flags.10?true contact:flags.11?true mutual_contact:flags.12?true deleted:flags.13?true bot:flags.14?true bot_chat_history:flags.15?true bot_nochats:flags.16?true verified:flags.17?true restricted:flags.18?true min:flags.20?true bot_inline_geo:flags.21?true support:flags.23?true scam:flags.24?true apply_min_photo:flags.25?true fake:flags.26?true bot_attach_menu:flags.27?true premium:flags.28?true attach_menu_enabled:flags.29?true id:long access_hash:flags.0?long first_name:flags.1?string last_name:flags.2?string username:flags.3?string phone:flags.4?string photo:flags.5?UserProfilePhoto status:flags.6?UserStatus bot_info_version:flags.14?int restriction_reason:flags.18?Vector<RestrictionReason> bot_inline_placeholder:flags.19?string lang_code:flags.22?string = User;
```

[`attachMenuBot`](../../constructor/attachMenuBot/README.md) , [`autoDownloadSettings`](../../constructor/autoDownloadSettings/README.md) , [`document`](../../constructor/document/README.md) , [`encryptedFile`](../../constructor/encryptedFile/README.md) , [`fileHash`](../../constructor/fileHash/README.md) , [`invoice`](../../constructor/invoice/README.md) , [`messageActionPaymentSent`](../../constructor/messageActionPaymentSent/README.md) , [`messageActionPaymentSentMe`](../../constructor/messageActionPaymentSentMe/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md) , [`payments.paymentForm`](../../constructor/payments.paymentForm/README.md) , [`secureFile`](../../constructor/secureFile/README.md) , [`user`](../../constructor/user/README.md)

## Types `+2`

### Added 2

[`help.PremiumPromo`](../../type/help.PremiumPromo/README.md) , [`messages.TranscribedAudio`](../../type/messages.TranscribedAudio/README.md)
