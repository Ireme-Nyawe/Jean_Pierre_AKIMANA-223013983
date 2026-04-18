# andasy.hcl app configuration file generated for akimana-webp on Saturday, 18-Apr-26 22:21:08 SAST
#
# See https://github.com/quarksgroup/andasy-cli for information about how to use this file.

app_name = "akimana-webp"

app {

  env = {}

  port = 80

  primary_region = "kgl"

  compute {
    cpu      = 1
    memory   = 256
    cpu_kind = "shared"
  }

  process {
    name = "akimana-webp"
  }

}
