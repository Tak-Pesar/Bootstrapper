[Overview](../../README.md) / [Layers](../../layers.md) / Layer 46

# Layer 46

Compared with layer 45

* Date : 2016-02-12
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/189d0e8de383a22fbc4e397d87b8ff944a6e3dfb/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 45](../../layer/45/README.md)
* Next : [Layer 47](../../layer/47/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/46/](https://tl.liveproto.dev/layer/46/)

## Methods `+1 ~2 -1`

### Added 1

```diff
+ channels.toggleInvites#49609307 channel:InputChannel enabled:Bool = Updates;
```

### Changed 2

```diff
- channels.getImportantHistory#ddb929cb channel:InputChannel offset_id:int add_offset:int limit:int max_id:int min_id:int = messages.Messages;
+ channels.getImportantHistory#8f494bb2 channel:InputChannel offset_id:int offset_date:int add_offset:int limit:int max_id:int min_id:int = messages.Messages;
- messages.getHistory#8a8ec2da peer:InputPeer offset_id:int add_offset:int limit:int max_id:int min_id:int = messages.Messages;
+ messages.getHistory#afa92846 peer:InputPeer offset_id:int offset_date:int add_offset:int limit:int max_id:int min_id:int = messages.Messages;
```

[`messages.getHistory`](../../method/messages.getHistory/README.md)

### Removed 1

```diff
- contacts.getSuggested#cd773428 limit:int = contacts.Suggested;
```

## Constructors `+5 ~3 -12`

### Added 5

```diff
+ inputMessagesFilterMusic#3751b49e = MessagesFilter;
+ inputMessagesFilterVoice#50f5c392 = MessagesFilter;
+ inputPrivacyKeyChatInvite#bdfb0426 = InputPrivacyKey;
+ privacyKeyChatInvite#500e6dfa = PrivacyKey;
+ updateBotInlineSend#f69e113 user_id:int query:string id:string = Update;
```

[`inputMessagesFilterMusic`](../../constructor/inputMessagesFilterMusic/README.md) , [`inputMessagesFilterVoice`](../../constructor/inputMessagesFilterVoice/README.md) , [`inputPrivacyKeyChatInvite`](../../constructor/inputPrivacyKeyChatInvite/README.md) , [`privacyKeyChatInvite`](../../constructor/privacyKeyChatInvite/README.md) , [`updateBotInlineSend`](../../constructor/updateBotInlineSend/README.md)

### Changed 3

```diff
- account.passwordInputSettings#bcfc532c flags:# new_salt:flags.0?bytes new_password_hash:flags.0?bytes hint:flags.0?string email:flags.1?string = account.PasswordInputSettings;
+ account.passwordInputSettings#86916deb flags:# new_salt:flags.0?bytes new_password_hash:flags.0?bytes hint:flags.0?string email:flags.1?string = account.PasswordInputSettings;
- channel#4b1b7506 flags:# creator:flags.0?true kicked:flags.1?true left:flags.2?true editor:flags.3?true moderator:flags.4?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true id:int access_hash:long title:string username:flags.6?string photo:ChatPhoto date:int version:int restriction_reason:flags.9?string = Chat;
+ channel#4b1b7506 flags:# creator:flags.0?true kicked:flags.1?true left:flags.2?true editor:flags.3?true moderator:flags.4?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true invites_enabled:flags.10?true id:int access_hash:long title:string username:flags.6?string photo:ChatPhoto date:int version:int restriction_reason:flags.9?string = Chat;
- documentAttributeAudio#ded218e0 duration:int title:string performer:string = DocumentAttribute;
+ documentAttributeAudio#9852f9c6 flags:# voice:flags.10?true duration:int title:flags.0?string performer:flags.1?string waveform:flags.2?bytes = DocumentAttribute;
```

[`account.passwordInputSettings`](../../constructor/account.passwordInputSettings/README.md) , [`channel`](../../constructor/channel/README.md) , [`documentAttributeAudio`](../../constructor/documentAttributeAudio/README.md)

### Removed 12

```diff
- audio#f9e35055 id:long access_hash:long date:int duration:int mime_type:string size:int dc_id:int = Audio;
- audioEmpty#586988d8 id:long = Audio;
- contacts.suggested#5649dcc5 results:Vector<ContactSuggested> users:Vector<User> = contacts.Suggested;
- contactSuggested#3de191a1 user_id:int mutual_contacts:int = ContactSuggested;
- inputAudio#77d440ff id:long access_hash:long = InputAudio;
- inputAudioEmpty#d95adc84 = InputAudio;
- inputAudioFileLocation#74dc404d id:long access_hash:long = InputFileLocation;
- inputMediaAudio#89938781 id:InputAudio = InputMedia;
- inputMediaUploadedAudio#4e498cab file:InputFile duration:int mime_type:string = InputMedia;
- inputMessagesFilterAudio#cfc87522 = MessagesFilter;
- inputMessagesFilterAudioDocuments#5afbf764 = MessagesFilter;
- messageMediaAudio#c6b68300 audio:Audio = MessageMedia;
```

## Types `-4`

### Removed 4

`Audio` , `contacts.Suggested` , `ContactSuggested` , `InputAudio`
